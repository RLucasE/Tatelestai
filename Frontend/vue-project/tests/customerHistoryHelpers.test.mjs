import { describe, it } from 'node:test';
import assert from 'node:assert/strict';
import {
  buildHistoryCsv,
  buildRefundRecords,
  buildSpendingAnalytics,
  formatPickupWindow,
  mergeCustomerPurchases,
  sortHistoryPurchases,
} from '../src/utils/customerHistoryHelpers.js';

describe('customerHistoryHelpers', () => {
  it('fusiona compras retiradas, canceladas, vencidas y reclamos sin duplicar ni incluir reservas activas sin cierre', () => {
    const historyApi = [
      {
        sell_id: 10,
        state: 'picked_up',
        is_picked_up: true,
        picked_up_at: '2026-10-10T18:30:00Z',
        created_at: '2026-10-10T12:00:00Z',
        payment_status: 'approved',
        gross_amount: 4000,
        total_price: 4000,
        establishment: { id: 1, name: 'Panadería Sur', type: { id: 2, name: 'Panaderías' } },
        offers: [{ offer_quantity: 2, pack_name: 'Pack Dulce', pack_price: 2000, minimum_value: 3500 }],
      },
    ];

    const reservationsApi = [
      {
        id: 11,
        state: 'cancelled',
        is_picked_up: false,
        payment_status: 'refunded',
        refunded_amount: 3000,
        refunded_at: '2026-10-12T10:00:00Z',
        created_at: '2026-10-12T08:00:00Z',
        cancelled_by: 'seller',
        cancellation_reason: 'Sin stock al cierre',
        establishment: { id: 2, name: 'Café Norte', type: { id: 3, name: 'Cafeterías' } },
        sell_details: [{ offer_quantity: 1, pack_name: 'Pack Café', pack_price: 3000 }],
      },
      {
        id: 12,
        state: 'ready',
        is_picked_up: false,
        payment_status: 'approved',
        created_at: '2026-10-15T10:00:00Z',
        establishment: { id: 2, name: 'Café Norte' },
        sell_details: [{ offer_quantity: 1, pack_name: 'Activo sin retirar', pack_price: 2500 }],
      },
    ];

    const claimsApi = [
      {
        id: 50,
        sell_id: 10,
        status: 'approved',
        reason: 'missing_items',
        reason_label: 'Faltaron productos',
        refund_amount: 1500,
        refunded_at: '2026-10-11T15:00:00Z',
        evidences: [{ id: 1, original_name: 'foto.jpg', url: '/claims/50/evidences/1' }],
      },
    ];

    const merged = mergeCustomerPurchases(historyApi, reservationsApi, claimsApi);
    assert.equal(merged.length, 2);

    const pickedUp = merged.find((p) => p.sell_id === 10);
    assert.ok(pickedUp);
    assert.equal(pickedUp.saved_amount, 3000); // 2 * (3500 - 2000)
    assert.equal(pickedUp.claim.id, 50);
    assert.equal(pickedUp.claim.evidences.length, 1);

    const cancelled = merged.find((p) => p.sell_id === 11);
    assert.ok(cancelled);
    assert.equal(cancelled.saved_amount, 0);
    assert.equal(cancelled.effective_spent, 0);
  });

  it('construye lista de reembolsos reales combinando reclamos aprobados y cancelaciones sin duplicar', () => {
    const purchases = mergeCustomerPurchases(
      [
        {
          sell_id: 10,
          state: 'picked_up',
          is_picked_up: true,
          payment_status: 'partially_refunded',
          payment_method: 'credit_card',
          payment_id: 'MP-999',
          refunded_amount: 1500,
          created_at: '2026-10-10T12:00:00Z',
          establishment: { id: 1, name: 'Panadería Sur' },
          offers: [{ offer_quantity: 1, pack_price: 4000 }],
        },
      ],
      [
        {
          id: 11,
          state: 'cancelled',
          is_picked_up: false,
          payment_status: 'refunded',
          payment_method: 'account_money',
          payment_id: 'MP-777',
          refunded_amount: 3000,
          refunded_at: '2026-10-12T10:00:00Z',
          created_at: '2026-10-12T08:00:00Z',
          cancelled_by: 'seller',
          cancellation_reason: 'Local cerrado por corte de luz',
          establishment: { id: 2, name: 'Café Norte' },
          sell_details: [{ offer_quantity: 1, pack_price: 3000 }],
        },
      ],
      [
        {
          id: 50,
          sell_id: 10,
          status: 'approved',
          reason_label: 'Faltaron productos',
          refund_amount: 1500,
          gateway_refund_id: 'REF-501',
          refunded_at: '2026-10-11T15:00:00Z',
          establishment: { id: 1, name: 'Panadería Sur' },
          sell: { gross_amount: 4000, payment_status: 'partially_refunded' },
        },
      ]
    );

    const refunds = buildRefundRecords(purchases, [
      {
        id: 50,
        sell_id: 10,
        status: 'approved',
        reason_label: 'Faltaron productos',
        refund_amount: 1500,
        gateway_refund_id: 'REF-501',
        refunded_at: '2026-10-11T15:00:00Z',
        establishment: { id: 1, name: 'Panadería Sur' },
        sell: { gross_amount: 4000, payment_status: 'partially_refunded' },
      },
    ]);

    assert.equal(refunds.length, 2);
    assert.equal(refunds[0].originLabel, 'Cancelación del comercio • Compra #11');
    assert.equal(refunds[1].referenceCode, 'Ref. REF-501');
    assert.equal(refunds[1].isPartial, true);
  });

  it('calcula analíticas reales de gasto, ahorro, rubros y top comercios sin datos mock', () => {
    const purchases = mergeCustomerPurchases([
      {
        sell_id: 1,
        state: 'picked_up',
        is_picked_up: true,
        picked_up_at: '2026-03-10T18:00:00Z',
        created_at: '2026-03-10T10:00:00Z',
        payment_status: 'approved',
        gross_amount: 2000,
        establishment: { id: 1, name: 'Panadería Sur', type: { id: 1, name: 'Panaderías' } },
        offers: [{ offer_quantity: 1, pack_name: 'Pack 1', pack_price: 2000, minimum_value: 4000 }],
      },
      {
        sell_id: 2,
        state: 'picked_up',
        is_picked_up: true,
        picked_up_at: '2026-05-12T18:00:00Z',
        created_at: '2026-05-12T10:00:00Z',
        payment_status: 'approved',
        gross_amount: 6000,
        establishment: { id: 2, name: 'Bistró Centro', type: { id: 2, name: 'Restaurantes' } },
        offers: [{ offer_quantity: 2, pack_name: 'Pack 2', pack_price: 3000, minimum_value: 5000 }],
      },
      {
        sell_id: 3,
        state: 'cancelled',
        is_picked_up: false,
        created_at: '2026-05-15T10:00:00Z',
        payment_status: 'refunded',
        refunded_amount: 4000,
        gross_amount: 4000,
        establishment: { id: 2, name: 'Bistró Centro', type: { id: 2, name: 'Restaurantes' } },
        offers: [{ offer_quantity: 1, pack_name: 'Cancelado', pack_price: 4000, minimum_value: 8000 }],
      },
    ]);

    const monthly = buildSpendingAnalytics(purchases, { year: 2026, granularity: 'meses' });
    assert.equal(monthly.totalSpent, 8000);
    assert.equal(monthly.totalSaved, 6000); // (4000-2000) + 2*(5000-3000)
    assert.equal(monthly.totalPacks, 3);
    assert.equal(monthly.buckets.length, 12);
    assert.equal(monthly.buckets[2].spent, 2000); // Marzo
    assert.equal(monthly.buckets[4].spent, 6000); // Mayo (excluye #3 cancelada)
    assert.equal(monthly.categoryBreakdown[0].name, 'Restaurantes');
    assert.equal(monthly.categoryBreakdown[0].percent, 75);
    assert.equal(monthly.topEstablishments.length, 2);

    const csv = buildHistoryCsv(purchases);
    assert.match(csv, /"Panadería Sur"/);
    assert.match(csv, /"Cancelada • Reembolsada"/);
  });

  it('no computa ahorro rescatado en órdenes vencidas sin retirar ni franja horaria invertida', () => {
    const [expired] = mergeCustomerPurchases([], [
      {
        id: 77,
        state: 'expired',
        is_picked_up: false,
        payment_status: 'approved',
        created_at: '2026-10-12T08:00:00Z',
        establishment: { id: 3, name: 'Kiosco Centro' },
        sell_details: [{ offer_quantity: 2, pack_name: 'Pack Vencido', pack_price: 2000, minimum_value: 5000 }],
      },
    ]);

    assert.equal(expired.saved_amount, 0);
    assert.equal(formatPickupWindow('2026-10-12T17:00:00Z', '2026-10-12T15:00:00Z').startsWith('Hasta '), true);
  });

  it('ordena el historial por hora exacta de retiro como opción principal y mantiene orden por compra e importe', () => {
    const purchases = mergeCustomerPurchases(
      [
        {
          sell_id: 45,
          state: 'picked_up',
          is_picked_up: true,
          picked_up_at: '2026-11-14T19:40:00Z', // retirada más tarde
          created_at: '2026-11-14T15:00:00Z', // comprada primero
          max_pickup_datetime: '2026-11-14T19:26:00Z',
          payment_status: 'approved',
          gross_amount: 3500,
          establishment: { id: 1, name: 'Café del Convento' },
          offers: [{ offer_quantity: 1, pack_price: 3500 }],
        },
        {
          sell_id: 48,
          state: 'picked_up',
          is_picked_up: true,
          picked_up_at: '2026-11-14T18:10:00Z', // retirada más temprano
          created_at: '2026-11-14T17:00:00Z', // comprada última
          max_pickup_datetime: '2026-11-14T19:26:00Z',
          payment_status: 'approved',
          gross_amount: 9000,
          establishment: { id: 1, name: 'Café del Convento' },
          offers: [{ offer_quantity: 2, pack_price: 4500 }],
        },
        {
          sell_id: 47,
          state: 'picked_up',
          is_picked_up: true,
          picked_up_at: '2026-11-14T19:05:00Z', // retirada en el medio
          created_at: '2026-11-14T16:00:00Z',
          max_pickup_datetime: '2026-11-14T21:26:00Z', // ventana más tardía
          payment_status: 'approved',
          gross_amount: 7500,
          establishment: { id: 1, name: 'Café del Convento' },
          offers: [{ offer_quantity: 3, pack_price: 2500 }],
        },
      ],
      [
        {
          id: 49,
          state: 'cancelled',
          is_picked_up: false,
          payment_status: 'refunded',
          refunded_amount: 4000,
          refunded_at: '2026-11-14T20:00:00Z',
          created_at: '2026-11-14T17:30:00Z',
          gross_amount: 4000,
          establishment: { id: 1, name: 'Café del Convento' },
          sell_details: [{ offer_quantity: 1, pack_price: 4000 }],
        },
      ]
    );

    const byPickupTime = sortHistoryPurchases(purchases, 'picked_up_recent');
    assert.deepEqual(
      byPickupTime.map((p) => p.sell_id),
      [45, 47, 48, 49]
    );

    const byPurchaseDate = sortHistoryPurchases(purchases, 'recent');
    assert.deepEqual(
      byPurchaseDate.map((p) => p.sell_id),
      [49, 48, 47, 45]
    );

    const byPriceDesc = sortHistoryPurchases(purchases, 'price_desc');
    assert.deepEqual(
      byPriceDesc.map((p) => p.sell_id),
      [48, 47, 49, 45]
    );

    const byPriceAsc = sortHistoryPurchases(purchases, 'price_asc');
    assert.deepEqual(
      byPriceAsc.map((p) => p.sell_id),
      [45, 49, 47, 48]
    );
  });
});

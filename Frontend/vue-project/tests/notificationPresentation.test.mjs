import { describe, it } from 'node:test';
import assert from 'node:assert/strict';
import {
  resolveNotificationTarget,
  getNotificationActionLabel,
  getNotificationVisual,
  getNotificationHighlights,
  presentNotification,
} from '../src/utils/notificationPresentation.js';

describe('notificationPresentation', () => {
  it('redirige claim_created a /adm/claims con claim_id y etiqueta contextual para admin', () => {
    const item = {
      event_type: 'claim_created',
      sell_id: 45,
      action_url: '/adm/claims',
      meta: { claim_id: 19, reason: 'spoiled_food', was_picked_up_at_claim: true },
    };

    const presented = presentNotification(item);
    assert.deepEqual(presented.target, {
      path: '/adm/claims',
      query: { claim_id: '19' },
    });
    assert.equal(presented.actionLabel, 'Evaluar reclamo');
    assert.equal(presented.iconKind, 'warning');
    assert.equal(presented.toastType, 'warning');
    assert.deepEqual(
      presented.highlights.map((h) => h.label),
      ['Reclamo #19', 'Compra #45']
    );
  });

  it('redirige order_picked_up y cancelled_by_seller a /customer/history?tab=compras con sell_id', () => {
    const pickedUp = {
      event_type: 'order_picked_up',
      sell_id: 88,
      action_url: '/customer/history',
    };
    assert.deepEqual(resolveNotificationTarget(pickedUp), {
      path: '/customer/history',
      query: { tab: 'compras', sell_id: '88' },
    });
    assert.equal(getNotificationActionLabel(pickedUp), 'Ver en historial');

    const cancelledBySeller = {
      event_type: 'cancelled_by_seller',
      sell_id: 95,
      action_url: '/customer/purchases',
    };
    assert.deepEqual(resolveNotificationTarget(cancelledBySeller), {
      path: '/customer/history',
      query: { tab: 'compras', sell_id: '95' },
    });
    assert.equal(getNotificationActionLabel(cancelledBySeller), 'Ver en historial');
  });

  it('redirige claim_approved a /customer/history?tab=reembolsos y claim_rejected a ?tab=reclamos con claim_id y sell_id', () => {
    const approvedClaim = {
      event_type: 'claim_approved',
      sell_id: 88,
      action_url: '/customer/history',
      meta: { claim_id: 7, refund_amount: 1500, is_partial: true },
    };
    const presentedApproved = presentNotification(approvedClaim);
    assert.deepEqual(presentedApproved.target, {
      path: '/customer/history',
      query: { tab: 'reembolsos', claim_id: '7', sell_id: '88' },
    });
    assert.equal(presentedApproved.actionLabel, 'Ver reembolso');
    assert.equal(presentedApproved.toastType, 'success');
    assert.deepEqual(
      presentedApproved.highlights.map((h) => h.label),
      ['Reclamo #7', 'Compra #88', 'Reembolso parcial: $1.500']
    );

    const rejectedClaim = {
      event_type: 'claim_rejected',
      sell_id: 91,
      action_url: '/customer/purchases',
      meta: { claim_id: 12, is_abusive: true, was_picked_up_at_claim: false },
    };

    const presentedRejected = presentNotification(rejectedClaim);
    assert.deepEqual(presentedRejected.target, {
      path: '/customer/history',
      query: { tab: 'reclamos', claim_id: '12', sell_id: '91' },
    });
    assert.equal(presentedRejected.actionLabel, 'Ver reclamo');
    assert.equal(presentedRejected.iconKind, 'close');
    assert.equal(presentedRejected.toastType, 'error');
    assert.ok(presentedRejected.highlights.some((h) => h.label === 'Marcado abusivo'));
  });

  it('redirige alertas de carrito a /customer/carrito con ícono de carrito y chips de stock', () => {
    const reduced = {
      event_type: 'cart_item_stock_reduced',
      offer_id: 15,
      action_url: '/customer/carrito',
      meta: { offer_id: 15, cart_quantity: 3, available_quantity: 1 },
    };

    const presented = presentNotification(reduced);
    assert.deepEqual(presented.target, { path: '/customer/carrito' });
    assert.equal(presented.actionLabel, 'Revisar carrito');
    assert.equal(presented.iconKind, 'cart');
    assert.equal(presented.toastType, 'warning');
    assert.deepEqual(presented.highlights, [
      { label: 'En carrito: 3 • Disp.: 1', tone: 'warning' },
    ]);

    const soldOut = {
      event_type: 'cart_item_sold_out',
      offer_id: 15,
      action_url: '/customer/carrito',
      meta: { offer_id: 15, cart_quantity: 2, available_quantity: 0 },
    };
    assert.equal(getNotificationActionLabel(soldOut), 'Ir al carrito');
    assert.equal(getNotificationVisual(soldOut.event_type).toastType, 'error');
    assert.equal(getNotificationVisual(soldOut.event_type).iconKind, 'cart');
  });

  it('normaliza notificaciones de vendedor (/seller/ventas -> /seller/sells) y filtros de cancelación', () => {
    const newSale = {
      event_type: 'new_sale',
      sell_id: 21,
      action_url: '/seller/sells',
      meta: { sell_id: 21, total_amount: 5000 },
    };
    assert.deepEqual(resolveNotificationTarget(newSale), {
      path: '/seller/sells',
      query: { sell_id: '21' },
    });
    assert.equal(getNotificationActionLabel(newSale), 'Ver venta #21');
    assert.ok(getNotificationHighlights(newSale).some((h) => h.label === 'Total: $5.000'));

    const cancelled = {
      event_type: 'cancelled_by_customer',
      sell_id: 22,
      action_url: '/seller/sells',
    };
    assert.deepEqual(resolveNotificationTarget(cancelled), {
      path: '/seller/sells',
      query: { status: 'cancelled', sell_id: '22' },
    });
    assert.equal(getNotificationActionLabel(cancelled), 'Ver cancelación #22');

    const sellerRefund = {
      event_type: 'claim_refunded_seller',
      sell_id: 23,
      action_url: '/seller/ventas',
      meta: { claim_id: 4, refund_amount: 2000 },
    };
    assert.deepEqual(resolveNotificationTarget(sellerRefund), {
      path: '/seller/sells',
      query: { sell_id: '23' },
    });
    assert.equal(getNotificationActionLabel(sellerRefund), 'Ver venta #23');

    const offerSoldOut = {
      event_type: 'offer_sold_out',
      offer_id: 99,
      action_url: '/seller/my-offers',
    };
    assert.deepEqual(resolveNotificationTarget(offerSoldOut), {
      path: '/seller/my-offers',
      query: { offer_id: '99' },
    });
    assert.equal(getNotificationActionLabel(offerSoldOut), 'Ver mis packs');
  });

  it('maneja fallback para notificaciones desconocidas o sin action_url válida', () => {
    assert.equal(resolveNotificationTarget({ event_type: 'info', action_url: 'https://evil.com' }), null);
    assert.deepEqual(resolveNotificationTarget({ event_type: 'info', action_url: '/customer/history' }), {
      path: '/customer/history',
    });
    assert.deepEqual(
      resolveNotificationTarget({ event_type: 'info', action_url: '/customer/history', sell_id: 50 }),
      {
        path: '/customer/history',
        query: { sell_id: '50' },
      }
    );
    assert.equal(resolveNotificationTarget({ event_type: 'custom', action_url: '/adm/reports' }), '/adm/reports');
    assert.equal(getNotificationActionLabel({ event_type: 'custom' }), 'Ver detalle');
  });
});

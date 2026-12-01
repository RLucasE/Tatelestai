const MONTH_SHORT_ES = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];

const PAYMENT_METHOD_LABELS = {
  account_money: 'Dinero en cuenta (Mercado Pago)',
  credit_card: 'Tarjeta de crédito',
  debit_card: 'Tarjeta de débito',
  ticket: 'Pago en efectivo',
  bank_transfer: 'Transferencia bancaria',
  mercadopago: 'Mercado Pago',
};

export function formatCurrencyAr(value) {
  const num = Number(value ?? 0);
  if (!Number.isFinite(num)) return '$0';
  return '$' + Math.round(num).toLocaleString('es-AR');
}

export function formatCurrencyArExact(value) {
  const num = Number(value ?? 0);
  if (!Number.isFinite(num)) return '$0';
  return '$' + num.toLocaleString('es-AR', {
    minimumFractionDigits: num % 1 === 0 ? 0 : 2,
    maximumFractionDigits: 2,
  });
}

export function formatPaymentMethod(method) {
  if (!method) return 'Mercado Pago';
  const normalized = String(method).toLowerCase().trim();
  return PAYMENT_METHOD_LABELS[normalized] || method;
}

export function formatShortDate(dateStr) {
  if (!dateStr) return '—';
  const date = new Date(dateStr);
  if (Number.isNaN(date.getTime())) return '—';
  return date.toLocaleDateString('es-AR', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  });
}

export function formatShortDateTime(dateStr) {
  if (!dateStr) return '—';
  const date = new Date(dateStr);
  if (Number.isNaN(date.getTime())) return '—';
  return date.toLocaleDateString('es-AR', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
}

export function formatPickupWindow(startStr, endStr) {
  if (!endStr) return null;
  const end = new Date(endStr);
  if (Number.isNaN(end.getTime())) return null;
  const endHm = end.toLocaleTimeString('es-AR', { hour: '2-digit', minute: '2-digit' });
  if (startStr) {
    const start = new Date(startStr);
    if (!Number.isNaN(start.getTime()) && start.getTime() < end.getTime()) {
      const startHm = start.toLocaleTimeString('es-AR', { hour: '2-digit', minute: '2-digit' });
      return `${startHm} a ${endHm} hs`;
    }
  }
  return `Hasta ${endHm} hs`;
}

export function normalizeHistoryPurchase(raw) {
  if (!raw || typeof raw !== 'object') return null;

  const sellId = Number(raw.sell_id ?? raw.id ?? 0);
  if (!sellId) return null;

  const offers = Array.isArray(raw.offers)
    ? raw.offers
    : Array.isArray(raw.sell_details)
      ? raw.sell_details
      : [];

  const computedTotal = offers.reduce(
    (sum, detail) => sum + Number(detail.offer_quantity || 1) * Number(detail.pack_price ?? detail.price ?? 0),
    0
  );

  const paidAmount =
    raw.gross_amount != null && Number(raw.gross_amount) > 0
      ? Number(raw.gross_amount)
      : raw.total_price != null
        ? Number(raw.total_price)
        : computedTotal;

  const originalValue = offers.reduce((sum, detail) => {
    const qty = Number(detail.offer_quantity || 1);
    const unitMin =
      detail.minimum_value != null && Number(detail.minimum_value) > 0
        ? Number(detail.minimum_value)
        : Number(detail.pack_price ?? detail.price ?? 0);
    return sum + qty * unitMin;
  }, 0);

  const estimatedWeightKg = offers.reduce(
    (sum, detail) => sum + Number(detail.offer_quantity || 1) * Number(detail.estimated_weight_kg || 0),
    0
  );

  const totalPacks = offers.reduce((sum, detail) => sum + Number(detail.offer_quantity || 1), 0);

  const state = raw.state || (raw.is_picked_up ? 'picked_up' : 'pending');
  const paymentStatus = raw.payment_status || 'approved';
  const refundedAmount = Number(raw.refunded_amount ?? 0);
  const effectiveSpent = Math.max(0, paidAmount - refundedAmount);

  const isPickedUp = Boolean(raw.is_picked_up) || state === 'picked_up';
  const isRefunded = paymentStatus === 'refunded' || paymentStatus === 'partially_refunded';
  // Solo las compras efectivamente retiradas generan ahorro real por rescate de packs
  const savedAmount =
    isPickedUp && paymentStatus !== 'refunded' && originalValue > paidAmount
      ? Math.max(0, originalValue - paidAmount)
      : 0;

  const rating = raw.user_rating ?? raw.rating ?? raw.review?.rating ?? null;
  const eventDate = raw.picked_up_at || raw.refunded_at || raw.created_at || raw.updated_at;

  return {
    ...raw,
    sell_id: sellId,
    id: sellId,
    state,
    payment_status: paymentStatus,
    refunded_amount: refundedAmount,
    is_picked_up: isPickedUp,
    offers,
    sell_details: offers,
    total_price: paidAmount,
    paid_amount: paidAmount,
    original_value: originalValue,
    saved_amount: savedAmount,
    effective_spent: effectiveSpent,
    estimated_weight_kg: Number(estimatedWeightKg.toFixed(2)),
    total_packs: totalPacks,
    user_rating: rating,
    is_reviewed: Boolean(raw.is_reviewed || rating !== null),
    event_date: eventDate,
    is_refunded: isRefunded,
  };
}

export function isHistoricalPurchase(purchase) {
  if (!purchase) return false;
  return (
    purchase.is_picked_up ||
    purchase.state === 'picked_up' ||
    purchase.state === 'cancelled' ||
    purchase.state === 'expired' ||
    purchase.payment_status === 'refunded' ||
    purchase.payment_status === 'partially_refunded' ||
    Boolean(purchase.claim)
  );
}

export function mergeCustomerPurchases(historyRaw = [], otherRaw = [], claimsRaw = []) {
  const byId = new Map();

  for (const item of otherRaw) {
    const normalized = normalizeHistoryPurchase(item);
    if (normalized) {
      byId.set(normalized.sell_id, normalized);
    }
  }

  for (const item of historyRaw) {
    const normalized = normalizeHistoryPurchase(item);
    if (normalized) {
      const existing = byId.get(normalized.sell_id);
      byId.set(normalized.sell_id, existing ? { ...existing, ...normalized } : normalized);
    }
  }

  const claimsBySell = new Map();
  for (const claim of claimsRaw) {
    if (claim?.sell_id) {
      claimsBySell.set(Number(claim.sell_id), claim);
    }
  }

  const merged = [];
  for (const purchase of byId.values()) {
    const fullClaim = claimsBySell.get(purchase.sell_id);
    const enriched = fullClaim ? { ...purchase, claim: fullClaim } : purchase;
    if (isHistoricalPurchase(enriched)) {
      merged.push(enriched);
    }
  }

  merged.sort((a, b) => toTimestampMs(b.picked_up_at || b.event_date || b.created_at) - toTimestampMs(a.picked_up_at || a.event_date || a.created_at));
  return merged;
}

function toTimestampMs(dateValue) {
  if (!dateValue) return 0;
  const normalized =
    typeof dateValue === 'string' && dateValue.includes(' ') && !dateValue.includes('T')
      ? dateValue.replace(' ', 'T')
      : dateValue;
  const ms = new Date(normalized).getTime();
  return Number.isNaN(ms) ? 0 : ms;
}

function getPickedUpTimestampMs(purchase) {
  if (purchase?.picked_up_at) {
    return toTimestampMs(purchase.picked_up_at);
  }
  if (purchase?.is_picked_up || purchase?.state === 'picked_up') {
    return toTimestampMs(purchase.updated_at || purchase.created_at);
  }
  return 0;
}

export function sortHistoryPurchases(purchases = [], sortBy = 'picked_up_recent') {
  const list = [...purchases];

  if (sortBy === 'price_desc') {
    return list.sort((a, b) => {
      const diff = Number(b.paid_amount || 0) - Number(a.paid_amount || 0);
      if (diff !== 0) return diff;
      return getPickedUpTimestampMs(b) - getPickedUpTimestampMs(a) || Number(b.sell_id || 0) - Number(a.sell_id || 0);
    });
  }

  if (sortBy === 'price_asc') {
    return list.sort((a, b) => {
      const diff = Number(a.paid_amount || 0) - Number(b.paid_amount || 0);
      if (diff !== 0) return diff;
      return getPickedUpTimestampMs(b) - getPickedUpTimestampMs(a) || Number(b.sell_id || 0) - Number(a.sell_id || 0);
    });
  }

  if (sortBy === 'recent') {
    return list.sort((a, b) => {
      const diff = toTimestampMs(b.created_at) - toTimestampMs(a.created_at);
      if (diff !== 0) return diff;
      return Number(b.sell_id || 0) - Number(a.sell_id || 0);
    });
  }

  // Opción principal ('picked_up_recent'): ordena por la fecha y hora exacta en que se retiró
  return list.sort((a, b) => {
    const pickupA = getPickedUpTimestampMs(a);
    const pickupB = getPickedUpTimestampMs(b);

    if (pickupA > 0 && pickupB > 0) {
      if (pickupB !== pickupA) return pickupB - pickupA;
      return Number(b.sell_id || 0) - Number(a.sell_id || 0);
    }

    if (pickupA > 0 !== pickupB > 0) {
      return pickupB > 0 ? 1 : -1;
    }

    const fallbackDiff =
      toTimestampMs(b.event_date || b.refunded_at || b.created_at) -
      toTimestampMs(a.event_date || a.refunded_at || a.created_at);
    if (fallbackDiff !== 0) return fallbackDiff;
    return Number(b.sell_id || 0) - Number(a.sell_id || 0);
  });
}

export function getPurchaseStatusBadge(purchase) {
  if (!purchase) return { label: '—', tone: 'neutral' };
  if (purchase.payment_status === 'refunded') {
    return {
      label: purchase.state === 'cancelled' ? 'Cancelada • Reembolsada' : 'Reembolsada',
      tone: 'neutral',
    };
  }
  if (purchase.payment_status === 'partially_refunded') {
    return {
      label: `Reembolso parcial ${formatCurrencyAr(purchase.refunded_amount)}`,
      tone: 'warning',
    };
  }
  if (purchase.state === 'picked_up' || purchase.is_picked_up) {
    return { label: 'Retirada', tone: 'success' };
  }
  if (purchase.state === 'cancelled') {
    return { label: 'Cancelada', tone: 'neutral' };
  }
  if (purchase.state === 'expired') {
    return { label: 'Vencida sin retirar', tone: 'warning' };
  }
  return { label: 'En curso', tone: 'info' };
}

export function matchesPeriodDays(dateStr, period) {
  if (!period || period === 'all') return true;
  const days = Number(period);
  if (!Number.isFinite(days) || days <= 0) return true;
  if (!dateStr) return false;
  const date = new Date(dateStr);
  if (Number.isNaN(date.getTime())) return false;
  const cutoff = new Date();
  cutoff.setDate(cutoff.getDate() - days);
  return date.getTime() >= cutoff.getTime();
}

export function buildRefundRecords(purchases = [], claims = []) {
  const records = [];
  const coveredSellIds = new Set();

  for (const claim of claims) {
    const hasRefund =
      claim.status === 'approved' ||
      (claim.refund_amount != null && Number(claim.refund_amount) > 0) ||
      Boolean(claim.refunded_at);
    if (!hasRefund) continue;

    const linkedPurchase = purchases.find((p) => Number(p.sell_id) === Number(claim.sell_id));
    const sellGross = Number(claim.sell?.gross_amount ?? linkedPurchase?.paid_amount ?? 0);
    const amount = Number(claim.refund_amount ?? linkedPurchase?.refunded_amount ?? 0);
    const isPartial =
      claim.sell?.payment_status === 'partially_refunded' ||
      linkedPurchase?.payment_status === 'partially_refunded' ||
      (sellGross > 0 && amount > 0 && amount < sellGross);

    coveredSellIds.add(Number(claim.sell_id));
    records.push({
      key: `claim-${claim.id}`,
      date: claim.refunded_at || claim.reviewed_at || claim.updated_at || claim.created_at,
      establishmentName: claim.establishment?.name || linkedPurchase?.establishment?.name || 'Comercio',
      originLabel: `Reclamo #${claim.id} • Compra #${claim.sell_id}`,
      reason: claim.reason_label || 'Reclamo aprobado',
      paymentMethod: formatPaymentMethod(linkedPurchase?.payment_method),
      referenceCode: claim.gateway_refund_id
        ? `Ref. ${claim.gateway_refund_id}`
        : linkedPurchase?.payment_id
          ? `Pago #${linkedPurchase.payment_id}`
          : 'Acreditado al medio original',
      amount,
      isPartial,
      status: claim.refunded_at || claim.status === 'approved' ? 'accredited' : 'pending',
      statusLabel: claim.refunded_at || claim.status === 'approved' ? 'Acreditado ✓' : 'En proceso',
      sellId: Number(claim.sell_id),
      claimId: Number(claim.id),
      type: 'claim',
    });
  }

  for (const purchase of purchases) {
    if (coveredSellIds.has(Number(purchase.sell_id))) continue;
    const isRefunded =
      purchase.payment_status === 'refunded' ||
      purchase.payment_status === 'partially_refunded' ||
      Number(purchase.refunded_amount) > 0;
    if (!isRefunded) continue;

    const isPartial = purchase.payment_status === 'partially_refunded';
    const originTitle =
      purchase.cancelled_by === 'seller'
        ? 'Cancelación del comercio'
        : purchase.cancelled_by === 'customer'
          ? 'Cancelación voluntaria'
          : 'Devolución automática';

    records.push({
      key: `sell-${purchase.sell_id}`,
      date: purchase.refunded_at || purchase.updated_at || purchase.created_at,
      establishmentName: purchase.establishment?.name || 'Comercio',
      originLabel: `${originTitle} • Compra #${purchase.sell_id}`,
      reason:
        purchase.cancellation_reason ||
        (purchase.cancelled_by === 'seller'
          ? 'Cancelado por el establecimiento'
          : 'Cancelación dentro del plazo permitido'),
      paymentMethod: formatPaymentMethod(purchase.payment_method),
      referenceCode: purchase.payment_id
        ? `Pago #${purchase.payment_id}`
        : 'Reembolso automático',
      amount:
        Number(purchase.refunded_amount) > 0
          ? Number(purchase.refunded_amount)
          : Number(purchase.paid_amount || 0),
      isPartial,
      status: 'accredited',
      statusLabel: 'Acreditado ✓',
      sellId: Number(purchase.sell_id),
      claimId: null,
      type: 'cancellation',
    });
  }

  records.sort((a, b) => new Date(b.date || 0).getTime() - new Date(a.date || 0).getTime());
  return records;
}

function getMondayStart(date) {
  const copy = new Date(date.getFullYear(), date.getMonth(), date.getDate());
  const day = copy.getDay();
  const diff = copy.getDate() - day + (day === 0 ? -6 : 1);
  copy.setDate(diff);
  copy.setHours(0, 0, 0, 0);
  return copy;
}

export function getAvailableYears(purchases = [], refunds = []) {
  const years = new Set([new Date().getFullYear()]);
  for (const p of purchases) {
    const d = new Date(p.event_date || p.created_at || '');
    if (!Number.isNaN(d.getTime())) years.add(d.getFullYear());
  }
  for (const r of refunds) {
    const d = new Date(r.date || '');
    if (!Number.isNaN(d.getTime())) years.add(d.getFullYear());
  }
  return Array.from(years).sort((a, b) => b - a);
}

export function buildSpendingAnalytics(purchases = [], { year, granularity = 'semanas' } = {}) {
  const targetYear = Number(year || new Date().getFullYear());

  // Solo compras válidas no canceladas/reembolsadas al 100%
  const validPurchases = purchases.filter(
    (p) => p.state !== 'cancelled' && p.payment_status !== 'refunded'
  );

  const yearPurchases = validPurchases.filter((p) => {
    const d = new Date(p.event_date || p.created_at || '');
    return !Number.isNaN(d.getTime()) && d.getFullYear() === targetYear;
  });

  let buckets = [];
  const activeDataset = granularity === 'anio' ? validPurchases : yearPurchases;

  if (granularity === 'semanas') {
    // Últimas 8 semanas relativas a la última compra del año (o fecha actual si es el año en curso)
    const now = new Date();
    const anchorDate =
      targetYear === now.getFullYear()
        ? now
        : yearPurchases.length > 0
          ? new Date(Math.max(...yearPurchases.map((p) => new Date(p.event_date || p.created_at).getTime())))
          : new Date(targetYear, 11, 31);

    const anchorMonday = getMondayStart(anchorDate);
    const weekMap = new Map();

    for (let i = 7; i >= 0; i--) {
      const monday = new Date(anchorMonday);
      monday.setDate(anchorMonday.getDate() - i * 7);
      const key = monday.toISOString().slice(0, 10);
      const dd = String(monday.getDate()).padStart(2, '0');
      const mm = String(monday.getMonth() + 1).padStart(2, '0');
      weekMap.set(key, {
        key,
        label: `${dd}/${mm}`,
        fullLabel: `Semana del ${dd}/${mm}/${monday.getFullYear()}`,
        spent: 0,
        saved: 0,
        packs: 0,
        orders: 0,
        isCurrent: i === 0 && targetYear === now.getFullYear(),
      });
    }

    for (const p of yearPurchases) {
      const d = new Date(p.event_date || p.created_at || '');
      if (Number.isNaN(d.getTime())) continue;
      const mondayKey = getMondayStart(d).toISOString().slice(0, 10);
      const bucket = weekMap.get(mondayKey);
      if (bucket) {
        bucket.spent += p.effective_spent;
        bucket.saved += p.saved_amount;
        if (p.is_picked_up) bucket.packs += p.total_packs;
        bucket.orders += 1;
      }
    }

    buckets = Array.from(weekMap.values());
  } else if (granularity === 'meses') {
    const now = new Date();
    buckets = MONTH_SHORT_ES.map((name, monthIndex) => ({
      key: `${targetYear}-${monthIndex + 1}`,
      label: name,
      fullLabel: `${name} ${targetYear}`,
      spent: 0,
      saved: 0,
      packs: 0,
      orders: 0,
      isCurrent: targetYear === now.getFullYear() && monthIndex === now.getMonth(),
    }));

    for (const p of yearPurchases) {
      const d = new Date(p.event_date || p.created_at || '');
      if (Number.isNaN(d.getTime())) continue;
      const b = buckets[d.getMonth()];
      if (b) {
        b.spent += p.effective_spent;
        b.saved += p.saved_amount;
        if (p.is_picked_up) b.packs += p.total_packs;
        b.orders += 1;
      }
    }
  } else {
    const yearMap = new Map();
    for (const p of validPurchases) {
      const d = new Date(p.event_date || p.created_at || '');
      if (Number.isNaN(d.getTime())) continue;
      const y = d.getFullYear();
      if (!yearMap.has(y)) {
        yearMap.set(y, {
          key: String(y),
          label: String(y),
          fullLabel: `Año ${y}`,
          spent: 0,
          saved: 0,
          packs: 0,
          orders: 0,
          isCurrent: y === targetYear,
        });
      }
      const b = yearMap.get(y);
      b.spent += p.effective_spent;
      b.saved += p.saved_amount;
      if (p.is_picked_up) b.packs += p.total_packs;
      b.orders += 1;
    }

    if (yearMap.size === 0) {
      yearMap.set(targetYear, {
        key: String(targetYear),
        label: String(targetYear),
        fullLabel: `Año ${targetYear}`,
        spent: 0,
        saved: 0,
        packs: 0,
        orders: 0,
        isCurrent: true,
      });
    }

    buckets = Array.from(yearMap.values()).sort((a, b) => Number(a.key) - Number(b.key));
  }

  const maxChartValue = Math.max(
    1,
    ...buckets.map((b) => Math.max(b.spent, b.saved))
  );

  // Horizontes resumen reales
  const totalSpentDataset = activeDataset.reduce((sum, p) => sum + p.effective_spent, 0);
  const totalSavedDataset = activeDataset.reduce((sum, p) => sum + p.saved_amount, 0);
  const totalPacksDataset = activeDataset.reduce((sum, p) => sum + (p.is_picked_up ? p.total_packs : 0), 0);
  const totalWeightKg = activeDataset.reduce(
    (sum, p) => sum + (p.is_picked_up ? p.estimated_weight_kg || 0 : 0),
    0
  );

  const nonZeroBuckets = buckets.filter((b) => b.orders > 0);
  const latestBucket = buckets[buckets.length - 1] || { fullLabel: 'Sin datos', spent: 0, packs: 0 };
  const activeBucketsAvg =
    nonZeroBuckets.length > 0
      ? nonZeroBuckets.reduce((sum, b) => sum + b.spent, 0) / nonZeroBuckets.length
      : 0;

  const currentMonth = new Date().getMonth();
  const thisMonthSpent = yearPurchases
    .filter((p) => {
      const d = new Date(p.event_date || p.created_at || '');
      return !Number.isNaN(d.getTime()) && d.getMonth() === currentMonth;
    })
    .reduce((sum, p) => sum + p.effective_spent, 0);
  const thisMonthOrders = yearPurchases.filter((p) => {
    const d = new Date(p.event_date || p.created_at || '');
    return !Number.isNaN(d.getTime()) && d.getMonth() === currentMonth;
  }).length;

  const grossPlusSaved = totalSpentDataset + totalSavedDataset;
  const savingsPct = grossPlusSaved > 0 ? Math.round((totalSavedDataset / grossPlusSaved) * 100) : 0;

  // Desglose por rubro real del comercio
  const catMap = new Map();
  for (const p of activeDataset) {
    const catName = p.establishment?.type?.name || 'Otros rubros';
    if (!catMap.has(catName)) {
      catMap.set(catName, { name: catName, spent: 0, orders: 0, packs: 0 });
    }
    const c = catMap.get(catName);
    c.spent += p.effective_spent;
    c.orders += 1;
    c.packs += p.total_packs;
  }

  const categoryBreakdown = Array.from(catMap.values())
    .sort((a, b) => b.spent - a.spent)
    .map((cat) => ({
      ...cat,
      percent: totalSpentDataset > 0 ? Math.round((cat.spent / totalSpentDataset) * 100) : 0,
    }));

  // Comercios donde más rescataste (Top 3 de compras retiradas)
  const storeMap = new Map();
  for (const p of activeDataset.filter((item) => item.is_picked_up)) {
    const storeKey = p.establishment?.id || p.establishment?.name || 'Comercio';
    if (!storeMap.has(storeKey)) {
      storeMap.set(storeKey, {
        id: p.establishment?.id || storeKey,
        name: p.establishment?.name || 'Comercio',
        orders: 0,
        packs: 0,
        spent: 0,
      });
    }
    const s = storeMap.get(storeKey);
    s.orders += 1;
    s.packs += p.total_packs;
    s.spent += p.effective_spent;
  }

  const topEstablishments = Array.from(storeMap.values())
    .sort((a, b) => b.orders - a.orders || b.spent - a.spent)
    .slice(0, 3);

  return {
    buckets,
    maxChartValue,
    totalSpent: totalSpentDataset,
    totalSaved: totalSavedDataset,
    totalPacks: totalPacksDataset,
    totalOrders: activeDataset.length,
    totalWeightKg: Number(totalWeightKg.toFixed(1)),
    savingsPct,
    horizons: {
      latestLabel: latestBucket.fullLabel,
      latestSpent: latestBucket.spent,
      latestPacks: latestBucket.packs,
      averagePerActiveBucket: activeBucketsAvg,
      activeBucketCount: nonZeroBuckets.length,
      thisMonthSpent,
      thisMonthOrders,
    },
    categoryBreakdown,
    topEstablishments,
  };
}

export function buildHistoryCsv(purchases = []) {
  const headers = [
    'Orden',
    'Fecha',
    'Comercio',
    'Rubro',
    'Estado',
    'Packs',
    'ImportePagado',
    'Ahorro',
    'Reembolsado',
  ];

  const escapeCsv = (val) => {
    const str = String(val ?? '').replace(/"/g, '""');
    return `"${str}"`;
  };

  const rows = purchases.map((p) => {
    const packsText = (p.offers || [])
      .map((o) => `${o.offer_quantity || 1}x ${o.pack_name || 'Pack'}`)
      .join(' | ');
    return [
      `#${p.sell_id}`,
      formatShortDate(p.event_date || p.created_at),
      p.establishment?.name || 'Comercio',
      p.establishment?.type?.name || 'General',
      getPurchaseStatusBadge(p).label,
      packsText,
      Number(p.paid_amount || 0).toFixed(2),
      Number(p.saved_amount || 0).toFixed(2),
      Number(p.refunded_amount || 0).toFixed(2),
    ]
      .map(escapeCsv)
      .join(',');
  });

  return [headers.map(escapeCsv).join(','), ...rows].join('\n');
}

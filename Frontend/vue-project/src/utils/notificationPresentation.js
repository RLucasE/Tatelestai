const formatMoneyAr = (amount) => {
  const num = Number(amount);
  if (!Number.isFinite(num)) return null;
  return num.toLocaleString('es-AR', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  });
};

const normalizeRawActionUrl = (rawUrl, context = {}) => {
  if (!rawUrl || typeof rawUrl !== 'string' || !rawUrl.startsWith('/')) {
    return null;
  }

  const [pathOnly, rawQuery] = rawUrl.split('?');
  const parsedQuery = {};
  if (rawQuery) {
    for (const [key, value] of new URLSearchParams(rawQuery).entries()) {
      parsedQuery[key] = value;
    }
  }

  if (pathOnly === '/customer/history') {
    const query = {
      ...(context.claimId ? { tab: 'reclamos', claim_id: String(context.claimId) } : {}),
      ...(context.sellId ? { sell_id: String(context.sellId) } : {}),
      ...parsedQuery,
    };
    return Object.keys(query).length > 0 ? { path: '/customer/history', query } : { path: '/customer/history' };
  }

  if (pathOnly === '/customer/purchases') {
    const query = {
      ...(context.sellId ? { sell_id: String(context.sellId) } : {}),
      ...parsedQuery,
    };
    return Object.keys(query).length > 0 ? { path: '/customer/purchases', query } : { path: '/customer/purchases' };
  }

  if (pathOnly === '/seller/ventas') {
    return { path: '/seller/sells', ...(Object.keys(parsedQuery).length > 0 ? { query: parsedQuery } : {}) };
  }

  return rawUrl;
};

/**
 * Resuelve el destino de navegación Vue Router para una notificación,
 * contemplando tanto notificaciones nuevas como las ya persistidas en BD.
 */
export function resolveNotificationTarget(item) {
  if (!item) return null;

  const eventType = item.event_type || item.eventType || '';
  const sellId = item.sell_id ?? item.sellId ?? item.meta?.sell_id ?? null;
  const offerId = item.offer_id ?? item.offerId ?? item.meta?.offer_id ?? null;
  const claimId = item.claim_id ?? item.claimId ?? item.meta?.claim_id ?? null;
  const rawActionUrl = item.action_url ?? item.actionUrl ?? null;

  switch (eventType) {
    case 'claim_created':
      return {
        path: '/adm/claims',
        ...(claimId ? { query: { claim_id: String(claimId) } } : {}),
      };

    case 'claim_approved':
      return {
        path: '/customer/history',
        query: {
          tab: 'reembolsos',
          ...(claimId ? { claim_id: String(claimId) } : {}),
          ...(sellId ? { sell_id: String(sellId) } : {}),
        },
      };

    case 'claim_rejected':
      return {
        path: '/customer/history',
        query: {
          tab: 'reclamos',
          ...(claimId ? { claim_id: String(claimId) } : {}),
          ...(sellId ? { sell_id: String(sellId) } : {}),
        },
      };

    case 'order_picked_up':
    case 'cancelled_by_seller':
      return {
        path: '/customer/history',
        query: {
          tab: 'compras',
          ...(sellId ? { sell_id: String(sellId) } : {}),
        },
      };

    case 'cart_item_sold_out':
    case 'cart_item_stock_reduced':
      return { path: '/customer/carrito' };

    case 'new_sale':
    case 'claim_refunded_seller':
      return {
        path: '/seller/sells',
        ...(sellId ? { query: { sell_id: String(sellId) } } : {}),
      };

    case 'cancelled_by_customer':
      return {
        path: '/seller/sells',
        query: {
          status: 'cancelled',
          ...(sellId ? { sell_id: String(sellId) } : {}),
        },
      };

    case 'offer_sold_out':
      return {
        path: '/seller/my-offers',
        ...(offerId ? { query: { offer_id: String(offerId) } } : {}),
      };

    default:
      return normalizeRawActionUrl(rawActionUrl, { sellId, claimId });
  }
}

/**
 * Devuelve la etiqueta legible de acción para el enlace de la notificación.
 */
export function getNotificationActionLabel(item) {
  if (!item) return 'Ver detalle';

  const eventType = item.event_type || item.eventType || '';
  const sellId = item.sell_id ?? item.sellId ?? item.meta?.sell_id ?? null;

  switch (eventType) {
    case 'claim_created':
      return 'Evaluar reclamo';
    case 'claim_approved':
      return 'Ver reembolso';
    case 'claim_rejected':
      return 'Ver reclamo';
    case 'claim_refunded_seller':
      return sellId ? `Ver venta #${sellId}` : 'Ver ventas';
    case 'new_sale':
      return sellId ? `Ver venta #${sellId}` : 'Ver ventas';
    case 'cancelled_by_customer':
      return sellId ? `Ver cancelación #${sellId}` : 'Ver ventas';
    case 'cancelled_by_seller':
      return 'Ver en historial';
    case 'order_picked_up':
      return 'Ver en historial';
    case 'offer_sold_out':
      return 'Ver mis packs';
    case 'cart_item_stock_reduced':
      return 'Revisar carrito';
    case 'cart_item_sold_out':
      return 'Ir al carrito';
    default:
      return 'Ver detalle';
  }
}

/**
 * Devuelve ícono semántico, clases CSS y tipo de toast según event_type.
 */
export function getNotificationVisual(eventType) {
  switch (eventType) {
    case 'new_sale':
    case 'order_picked_up':
    case 'claim_approved':
      return {
        iconKind: 'check',
        iconClass: 'bg-success/15 text-success border-success/30',
        toastType: 'success',
      };

    case 'cancelled_by_seller':
    case 'claim_rejected':
      return {
        iconKind: 'close',
        iconClass: 'bg-danger/15 text-danger border-danger/30',
        toastType: 'error',
      };

    case 'cart_item_sold_out':
      return {
        iconKind: 'cart',
        iconClass: 'bg-danger/15 text-danger border-danger/30',
        toastType: 'error',
      };

    case 'cart_item_stock_reduced':
      return {
        iconKind: 'cart',
        iconClass: 'bg-warning/15 text-warning border-warning/35',
        toastType: 'warning',
      };

    case 'cancelled_by_customer':
    case 'offer_sold_out':
    case 'claim_created':
    case 'claim_refunded_seller':
      return {
        iconKind: 'warning',
        iconClass: 'bg-warning/15 text-warning border-warning/35',
        toastType: 'warning',
      };

    default:
      return {
        iconKind: 'info',
        iconClass: 'bg-brand/15 text-brand border-brand/30',
        toastType: 'info',
      };
  }
}

/**
 * Extrae chips de datos clave para mostrar contexto claro en la tarjeta de notificación.
 */
export function getNotificationHighlights(item) {
  if (!item) return [];

  const eventType = item.event_type || item.eventType || '';
  const meta = item.meta || {};
  const sellId = item.sell_id ?? item.sellId ?? meta.sell_id ?? null;
  const highlights = [];

  if (meta.claim_id) {
    highlights.push({ label: `Reclamo #${meta.claim_id}`, tone: 'neutral' });
  }

  if (sellId) {
    const prefix = ['new_sale', 'cancelled_by_customer', 'claim_refunded_seller'].includes(eventType)
      ? 'Venta'
      : 'Compra';
    highlights.push({ label: `${prefix} #${sellId}`, tone: 'neutral' });
  }

  if (meta.refund_amount !== undefined && meta.refund_amount !== null) {
    const formatted = formatMoneyAr(meta.refund_amount);
    if (formatted !== null) {
      const kind = meta.is_partial ? 'Reembolso parcial' : 'Reembolso';
      highlights.push({
        label: `${kind}: $${formatted}`,
        tone: eventType === 'claim_refunded_seller' ? 'warning' : 'success',
      });
    }
  } else if (meta.total_amount !== undefined && meta.total_amount !== null) {
    const formatted = formatMoneyAr(meta.total_amount);
    if (formatted !== null) {
      highlights.push({ label: `Total: $${formatted}`, tone: 'success' });
    }
  }

  if (meta.cart_quantity !== undefined && meta.available_quantity !== undefined) {
    highlights.push({
      label: `En carrito: ${meta.cart_quantity} • Disp.: ${meta.available_quantity}`,
      tone: Number(meta.available_quantity) === 0 ? 'danger' : 'warning',
    });
  }

  if (meta.is_abusive) {
    highlights.push({ label: 'Marcado abusivo', tone: 'danger' });
  }

  return highlights.slice(0, 3);
}

export function presentNotification(item) {
  const eventType = item?.event_type || item?.eventType || 'info';
  return {
    target: resolveNotificationTarget(item),
    actionLabel: getNotificationActionLabel(item),
    highlights: getNotificationHighlights(item),
    ...getNotificationVisual(eventType),
  };
}

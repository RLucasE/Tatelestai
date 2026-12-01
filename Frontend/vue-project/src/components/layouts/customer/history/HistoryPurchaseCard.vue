<script setup>
import { computed } from 'vue';
import {
  formatCurrencyAr,
  formatPickupWindow,
  formatShortDate,
  formatShortDateTime,
  getPurchaseStatusBadge,
} from '@/utils/customerHistoryHelpers';

const props = defineProps({
  purchase: {
    type: Object,
    required: true,
  },
  highlighted: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits([
  'open-receipt',
  'open-rating',
  'open-claim',
  'view-claim',
  'view-refund',
]);

const statusBadge = computed(() => getPurchaseStatusBadge(props.purchase));

const statusPillClass = computed(() => {
  switch (statusBadge.value.tone) {
    case 'success':
      return 'bg-success/12 text-success border-success/25';
    case 'warning':
      return 'bg-warning/15 text-brand border-warning/30';
    case 'info':
      return 'bg-brand/10 text-brand border-brand/25';
    default:
      return 'bg-surface-sunken text-content-secondary border-border-subtle';
  }
});

const dateSummaryText = computed(() => {
  const p = props.purchase;
  if (p.picked_up_at) {
    const windowStr = formatPickupWindow(p.pickup_start_datetime, p.max_pickup_datetime);
    return windowStr
      ? `Retirado ${formatShortDateTime(p.picked_up_at)} • Ventana: ${windowStr}`
      : `Retirado el ${formatShortDateTime(p.picked_up_at)}`;
  }
  if (p.state === 'cancelled') {
    return `Cancelada el ${formatShortDate(p.refunded_at || p.updated_at || p.created_at)}`;
  }
  if (p.state === 'expired') {
    return `Vencida el ${formatShortDate(p.max_pickup_datetime || p.created_at)}`;
  }
  return `Compra del ${formatShortDate(p.created_at)}`;
});

const packsLine = computed(() => {
  const offers = props.purchase.offers || [];
  if (offers.length === 0) return 'Pack sorpresa Tatelestai';
  return offers.map((o) => `${o.offer_quantity || 1}× ${o.pack_name || 'Pack sorpresa'}`).join('  •  ');
});

const subPriceLabel = computed(() => {
  const p = props.purchase;
  if (p.claim) {
    if (p.claim.status === 'pending' || p.claim.status === 'under_review') {
      return { text: `Reclamo #${p.claim.id} en revisión`, tone: 'warning' };
    }
    if (p.claim.status === 'approved') {
      const refunded = Number(p.claim.refund_amount ?? p.refunded_amount ?? 0);
      return {
        text: refunded > 0 ? `Reembolsado ${formatCurrencyAr(refunded)}` : 'Reclamo aprobado',
        tone: 'success',
      };
    }
    if (p.claim.status === 'rejected') {
      return { text: `Reclamo #${p.claim.id} rechazado`, tone: 'danger' };
    }
  }
  if (p.payment_status === 'refunded') {
    return { text: 'Acreditado en tu medio de pago', tone: 'muted' };
  }
  if (p.state === 'expired') {
    return { text: 'Ventana de retiro vencida', tone: 'muted' };
  }
  if (p.saved_amount > 0) {
    return { text: `Ahorraste ${formatCurrencyAr(p.saved_amount)}`, tone: 'success' };
  }
  if (p.estimated_weight_kg > 0) {
    return { text: `${p.estimated_weight_kg} kg rescatados`, tone: 'success' };
  }
  return null;
});

const subPriceClass = computed(() => {
  switch (subPriceLabel.value?.tone) {
    case 'success':
      return 'text-success';
    case 'warning':
      return 'text-brand-light';
    case 'danger':
      return 'text-danger';
    default:
      return 'text-content-muted';
  }
});
</script>

<template>
  <article
    :data-history-sell-id="purchase.sell_id"
    class="scroll-mt-24 bg-surface border rounded-[14px] px-5 py-[18px] transition-all duration-300 flex flex-col lg:flex-row lg:items-center justify-between gap-4"
    :class="
      highlighted
        ? 'border-brand ring-2 ring-brand/35 shadow-md'
        : 'border-border-subtle hover:border-brand/35 shadow-sm'
    "
  >
    <!-- Info Izquierda -->
    <div class="flex-1 min-w-0 space-y-1.5">
      <!-- MetaRow -->
      <div class="flex flex-wrap items-center gap-2 text-xs">
        <span class="font-mono font-bold text-content-strong tabular-nums">
          #{{ purchase.sell_id }}
        </span>
        <span class="text-content-muted">•</span>
        <span class="text-content-secondary">{{ dateSummaryText }}</span>

        <span
          class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border"
          :class="statusPillClass"
        >
          {{ statusBadge.label }}
        </span>

        <!-- Calificación existente -->
        <span
          v-if="purchase.is_reviewed && purchase.user_rating"
          class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-rescue/15 text-content-strong"
        >
          <span class="text-brand-light">★</span>
          <span>{{ Number(purchase.user_rating).toFixed(1) }}</span>
        </span>

        <!-- Botón Calificar si elegible -->
        <button
          v-else-if="purchase.can_review"
          type="button"
          class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-surface-sunken hover:bg-brand/10 text-brand border border-border-subtle hover:border-brand/30 transition-colors cursor-pointer"
          @click="emit('open-rating', purchase)"
        >
          <span>★ Calificar</span>
        </button>
      </div>

      <!-- Nombre Comercio + Dirección -->
      <div class="flex flex-wrap items-baseline gap-2">
        <h3 class="text-base font-bold text-content-strong font-heading truncate">
          {{ purchase.establishment?.name || 'Comercio adherido' }}
        </h3>
        <span v-if="purchase.establishment?.address" class="text-xs text-content-muted truncate">
          — {{ purchase.establishment.address }}
        </span>
      </div>

      <!-- Detalle de packs -->
      <p class="text-[13px] text-content-secondary truncate">
        {{ packsLine }}
      </p>
    </div>

    <!-- Derecha: Precio y Acciones -->
    <div class="flex flex-wrap sm:flex-nowrap items-center justify-between lg:justify-end gap-4 sm:gap-5 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-border-subtle/70">
      <div class="text-left lg:text-right">
        <div
          class="text-lg font-mono font-bold tabular-nums"
          :class="purchase.payment_status === 'refunded' ? 'text-content-muted line-through' : 'text-content-strong'"
        >
          {{ formatCurrencyAr(purchase.paid_amount) }}
        </div>
        <div
          v-if="subPriceLabel"
          class="text-[11px] font-semibold mt-0.5"
          :class="subPriceClass"
        >
          {{ subPriceLabel.text }}
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button
          type="button"
          class="h-[34px] px-3.5 rounded-[9px] bg-surface-sunken hover:bg-border-subtle/50 text-xs font-semibold text-content-strong transition-colors cursor-pointer"
          @click="emit('open-receipt', purchase)"
        >
          Comprobante
        </button>

        <button
          v-if="purchase.claim"
          type="button"
          class="h-[34px] px-3.5 rounded-[9px] bg-surface border border-border-subtle hover:border-brand text-xs font-bold text-brand transition-colors cursor-pointer"
          @click="emit('view-claim', purchase.claim.id)"
        >
          Ver reclamo #{{ purchase.claim.id }}
        </button>

        <button
          v-else-if="purchase.is_refunded"
          type="button"
          class="h-[34px] px-3.5 rounded-[9px] bg-surface border border-border-subtle hover:border-success text-xs font-bold text-success transition-colors cursor-pointer"
          @click="emit('view-refund', purchase.sell_id)"
        >
          Ver reembolso
        </button>

        <button
          v-else-if="purchase.can_claim"
          type="button"
          class="h-[34px] px-3.5 rounded-[9px] bg-surface border border-border-subtle hover:border-danger/60 hover:bg-danger/5 text-xs font-bold text-danger transition-colors cursor-pointer"
          @click="emit('open-claim', purchase)"
        >
          Reclamar
        </button>
      </div>
    </div>
  </article>
</template>

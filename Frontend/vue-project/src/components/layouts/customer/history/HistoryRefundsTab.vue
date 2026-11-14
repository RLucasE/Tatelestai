<script setup>
import { formatCurrencyArExact, formatShortDate } from '@/utils/customerHistoryHelpers';

defineProps({
  refunds: {
    type: Array,
    default: () => [],
  },
  totalRefunded: {
    type: Number,
    default: 0,
  },
  highlightedSellId: {
    type: [Number, String, null],
    default: null,
  },
  highlightedClaimId: {
    type: [Number, String, null],
    default: null,
  },
});

const emit = defineEmits(['view-claim', 'open-receipt']);

const isRowHighlighted = (row, highlightedSellId, highlightedClaimId) => {
  if (highlightedClaimId && row.claimId && Number(row.claimId) === Number(highlightedClaimId)) {
    return true;
  }
  if (highlightedSellId && Number(row.sellId) === Number(highlightedSellId)) {
    return true;
  }
  return false;
};
</script>

<template>
  <div class="space-y-4">
    <!-- Estado vacío -->
    <div
      v-if="refunds.length === 0"
      class="bg-surface border border-border-subtle rounded-[16px] p-10 text-center space-y-2"
    >
      <h3 class="text-lg font-bold text-content-strong font-heading">
        No registrás reembolsos en este período
      </h3>
      <p class="text-xs sm:text-sm text-content-secondary max-w-md mx-auto">
        Cuando un reclamo sea aprobado o una reserva sea cancelada dentro del plazo, vas a ver cada devolución acreditada acá.
      </p>
    </div>

    <!-- Tabla Figma 6120:4048 -->
    <div
      v-else
      class="bg-surface border border-border-subtle rounded-[16px] overflow-hidden shadow-sm"
    >
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[780px]">
          <thead>
            <tr class="bg-surface-sunken border-b border-border-subtle text-[11px] font-bold uppercase tracking-wider text-content-muted">
              <th class="px-5 py-3.5">Fecha</th>
              <th class="px-4 py-3.5">Origen y comercio</th>
              <th class="px-4 py-3.5">Motivo</th>
              <th class="px-4 py-3.5">Medio / Comprobante</th>
              <th class="px-4 py-3.5 text-right">Monto</th>
              <th class="px-4 py-3.5">Estado</th>
              <th class="px-5 py-3.5 text-right">Acción</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-border-subtle/70 text-[13px]">
            <tr
              v-for="row in refunds"
              :key="row.key"
              :data-refund-sell-id="row.sellId"
              :data-refund-claim-id="row.claimId || undefined"
              class="transition-colors"
              :class="
                isRowHighlighted(row, highlightedSellId, highlightedClaimId)
                  ? 'bg-brand/8 ring-1 ring-inset ring-brand/40'
                  : 'hover:bg-canvas/40'
              "
            >
              <td class="px-5 py-4 text-xs text-content-secondary whitespace-nowrap">
                {{ formatShortDate(row.date) }}
              </td>

              <td class="px-4 py-4">
                <div class="font-bold text-content-strong">
                  {{ row.establishmentName }}
                </div>
                <div class="text-xs text-content-secondary mt-0.5">
                  {{ row.originLabel }}
                </div>
              </td>

              <td class="px-4 py-4 text-xs text-content-secondary max-w-[240px]">
                {{ row.reason }}
              </td>

              <td class="px-4 py-4">
                <div class="text-xs font-medium text-content-strong">
                  {{ row.paymentMethod }}
                </div>
                <div class="text-[11px] font-mono text-content-muted mt-0.5">
                  {{ row.referenceCode }}
                </div>
              </td>

              <td class="px-4 py-4 text-right whitespace-nowrap">
                <span class="font-mono text-sm font-bold text-content-strong tabular-nums">
                  {{ formatCurrencyArExact(row.amount) }}
                </span>
                <span
                  v-if="row.isPartial"
                  class="block text-[10px] font-semibold text-brand-light"
                >
                  Parcial
                </span>
              </td>

              <td class="px-4 py-4 whitespace-nowrap">
                <span
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                  :class="
                    row.status === 'accredited'
                      ? 'bg-success/12 text-success'
                      : 'bg-warning/15 text-brand'
                  "
                >
                  {{ row.statusLabel }}
                </span>
              </td>

              <td class="px-5 py-4 text-right whitespace-nowrap">
                <button
                  v-if="row.claimId"
                  type="button"
                  class="h-8 px-3 rounded-[8px] border border-border-subtle hover:border-brand text-xs font-semibold text-content-strong transition-colors cursor-pointer"
                  @click="emit('view-claim', row.claimId)"
                >
                  Ver reclamo
                </button>
                <button
                  v-else
                  type="button"
                  class="h-8 px-3 rounded-[8px] border border-border-subtle hover:border-brand text-xs font-semibold text-content-strong transition-colors cursor-pointer"
                  @click="emit('open-receipt', row.sellId)"
                >
                  Comprobante
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer total real -->
      <div class="px-5 py-3.5 bg-canvas/50 border-t border-border-subtle flex flex-wrap items-center justify-between gap-2 text-xs">
        <span class="text-content-secondary">
          {{ refunds.length }} {{ refunds.length === 1 ? 'reembolso registrado' : 'reembolsos registrados' }}
        </span>
        <span class="font-bold text-content-strong">
          Total acreditado:
          <span class="font-mono text-success ml-1">{{ formatCurrencyArExact(totalRefunded) }}</span>
        </span>
      </div>
    </div>
  </div>
</template>

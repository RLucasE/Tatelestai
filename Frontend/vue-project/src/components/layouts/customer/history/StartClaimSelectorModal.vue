<script setup>
import { formatCurrencyAr, formatShortDate } from '@/utils/customerHistoryHelpers';

defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  eligiblePurchases: {
    type: Array,
    default: () => [],
  },
});

const emit = defineEmits(['update:modelValue', 'select-purchase']);

const close = () => emit('update:modelValue', false);
</script>

<template>
  <Teleport to="body">
    <div
      v-if="modelValue"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-surface-darkest/50 backdrop-blur-[2px]"
      @click.self="close"
    >
      <div
        role="dialog"
        aria-modal="true"
        aria-label="Seleccionar compra para iniciar reclamo"
        class="w-full max-w-lg rounded-[20px] bg-surface border border-border-subtle shadow-card overflow-hidden text-content"
      >
        <div class="flex items-center justify-between px-6 py-4 border-b border-border-subtle bg-surface-sunken/60">
          <div>
            <h3 class="text-lg font-extrabold text-content-strong font-heading">
              Iniciar un reclamo
            </h3>
            <p class="text-xs text-content-secondary mt-0.5">
              Elegí la compra sobre la que tuviste un inconveniente (cobertura de 14 días).
            </p>
          </div>
          <button
            type="button"
            aria-label="Cerrar"
            class="w-8 h-8 rounded-full flex items-center justify-center bg-surface border border-border-subtle text-content-secondary hover:text-content-strong cursor-pointer"
            @click="close"
          >
            ✕
          </button>
        </div>

        <div class="p-6 max-h-[65vh] overflow-y-auto space-y-3">
          <div
            v-if="eligiblePurchases.length === 0"
            class="rounded-[12px] bg-surface-sunken p-5 text-center space-y-1.5"
          >
            <p class="text-sm font-bold text-content-strong">
              No tenés compras elegibles en este momento
            </p>
            <p class="text-xs text-content-secondary leading-relaxed">
              Solo podés iniciar reclamos sobre compras con pago aprobado dentro de los últimos 14 días que no tengan un reclamo previo ni estén en ventana de cancelación inmediata.
            </p>
          </div>

          <button
            v-for="purchase in eligiblePurchases"
            :key="purchase.sell_id"
            type="button"
            class="w-full text-left rounded-[12px] border border-border-subtle hover:border-brand p-4 transition-colors cursor-pointer flex items-center justify-between gap-4"
            @click="close(); emit('select-purchase', purchase)"
          >
            <div class="min-w-0 space-y-0.5">
              <div class="flex items-center gap-2 text-xs">
                <span class="font-mono font-bold text-content-strong">#{{ purchase.sell_id }}</span>
                <span class="text-content-muted">•</span>
                <span class="text-content-secondary">{{ formatShortDate(purchase.event_date || purchase.created_at) }}</span>
              </div>
              <div class="text-sm font-bold text-content-strong truncate">
                {{ purchase.establishment?.name || 'Comercio adherido' }}
              </div>
              <div class="text-xs text-content-secondary truncate">
                {{ (purchase.offers || []).map((o) => `${o.offer_quantity || 1}× ${o.pack_name}`).join(' • ') }}
              </div>
            </div>

            <div class="text-right shrink-0 space-y-1">
              <div class="font-mono text-sm font-bold text-content-strong">
                {{ formatCurrencyAr(purchase.paid_amount) }}
              </div>
              <span class="inline-block text-[11px] font-bold text-brand">
                Seleccionar →
              </span>
            </div>
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

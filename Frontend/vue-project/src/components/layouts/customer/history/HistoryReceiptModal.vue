<script setup>
import { computed } from 'vue';
import {
  formatCurrencyArExact,
  formatPaymentMethod,
  formatPickupWindow,
  formatShortDateTime,
  getPurchaseStatusBadge,
} from '@/utils/customerHistoryHelpers';

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false,
  },
  purchase: {
    type: Object,
    default: null,
  },
});

const emit = defineEmits(['update:modelValue', 'open-claim', 'view-claim']);

const close = () => emit('update:modelValue', false);

const statusBadge = computed(() =>
  props.purchase ? getPurchaseStatusBadge(props.purchase) : { label: '—', tone: 'neutral' }
);

const pickupWindow = computed(() =>
  props.purchase
    ? formatPickupWindow(props.purchase.pickup_start_datetime, props.purchase.max_pickup_datetime)
    : null
);
</script>

<template>
  <Teleport to="body">
    <div
      v-if="modelValue && purchase"
      class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-surface-darkest/50 backdrop-blur-[2px]"
      @click.self="close"
    >
      <div
        role="dialog"
        aria-modal="true"
        :aria-label="`Comprobante de compra #${purchase.sell_id}`"
        class="w-full max-w-lg rounded-[20px] bg-surface border border-border-subtle shadow-card overflow-hidden text-content"
      >
        <!-- Header -->
        <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-border-subtle bg-surface-sunken/60">
          <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-content-muted block">
              Comprobante Digital
            </span>
            <h3 class="text-xl font-extrabold text-content-strong font-heading mt-0.5">
              Orden #{{ purchase.sell_id }}
            </h3>
            <p class="text-xs text-content-secondary mt-0.5">
              Emitida el {{ formatShortDateTime(purchase.created_at) }}
            </p>
          </div>

          <button
            type="button"
            aria-label="Cerrar comprobante"
            class="w-8 h-8 rounded-full flex items-center justify-center bg-surface border border-border-subtle text-content-secondary hover:text-content-strong transition-colors cursor-pointer"
            @click="close"
          >
            ✕
          </button>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">
          <!-- Comercio + Estado -->
          <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
              <div class="text-sm font-bold text-content-strong">
                {{ purchase.establishment?.name || 'Comercio adherido' }}
              </div>
              <div v-if="purchase.establishment?.address" class="text-xs text-content-secondary mt-0.5">
                {{ purchase.establishment.address }}
              </div>
              <div v-if="purchase.establishment?.type?.name" class="text-[11px] text-content-muted mt-0.5">
                Rubro: {{ purchase.establishment.type.name }}
              </div>
            </div>

            <span
              class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border"
              :class="
                statusBadge.tone === 'success'
                  ? 'bg-success/12 text-success border-success/25'
                  : statusBadge.tone === 'warning'
                    ? 'bg-warning/15 text-brand border-warning/30'
                    : 'bg-surface-sunken text-content-secondary border-border-subtle'
              "
            >
              {{ statusBadge.label }}
            </span>
          </div>

          <!-- Items -->
          <div class="rounded-[12px] bg-surface-sunken/70 border border-border-subtle/80 p-4 space-y-2.5">
            <div class="text-[11px] font-bold uppercase tracking-wider text-content-muted">
              Detalle de packs
            </div>
            <div
              v-for="(item, idx) in purchase.offers || []"
              :key="idx"
              class="flex items-start justify-between gap-3 text-xs"
            >
              <div>
                <span class="font-bold text-content-strong">
                  {{ item.offer_quantity || 1 }}× {{ item.pack_name || 'Pack sorpresa' }}
                </span>
                <p v-if="item.pack_description" class="text-[11px] text-content-secondary mt-0.5">
                  {{ item.pack_description }}
                </p>
              </div>
              <span class="font-mono font-bold text-content-strong shrink-0">
                {{ formatCurrencyArExact(Number(item.offer_quantity || 1) * Number(item.pack_price || 0)) }}
              </span>
            </div>
          </div>

          <!-- Datos de pago y retiro -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="rounded-[12px] border border-border-subtle p-3 space-y-1">
              <span class="text-[11px] text-content-muted block">Medio de pago</span>
              <span class="font-semibold text-content-strong block">
                {{ formatPaymentMethod(purchase.payment_method) }}
              </span>
              <span v-if="purchase.payment_id" class="font-mono text-[11px] text-content-secondary block">
                Operación #{{ purchase.payment_id }}
              </span>
            </div>

            <div class="rounded-[12px] border border-border-subtle p-3 space-y-1">
              <span class="text-[11px] text-content-muted block">
                {{ purchase.picked_up_at ? 'Retiro confirmado' : 'Ventana de retiro' }}
              </span>
              <span class="font-semibold text-content-strong block">
                {{
                  purchase.picked_up_at
                    ? formatShortDateTime(purchase.picked_up_at)
                    : pickupWindow || 'Sin confirmar'
                }}
              </span>
            </div>
          </div>

          <!-- Motivo de cancelación si aplica -->
          <div
            v-if="purchase.state === 'cancelled' && purchase.cancellation_reason"
            class="rounded-[12px] bg-surface-sunken border border-border-subtle px-4 py-3 text-xs"
          >
            <span class="font-bold text-content-strong">Motivo de cancelación:</span>
            <span class="text-content-secondary ml-1">{{ purchase.cancellation_reason }}</span>
          </div>

          <!-- Resumen económico -->
          <div class="border-t border-border-subtle pt-4 space-y-1.5 text-xs">
            <div class="flex items-center justify-between text-sm font-bold text-content-strong">
              <span>Total abonado</span>
              <span class="font-mono">{{ formatCurrencyArExact(purchase.paid_amount) }}</span>
            </div>
            <div
              v-if="purchase.saved_amount > 0"
              class="flex items-center justify-between text-success font-semibold"
            >
              <span>Ahorro estimado respecto al valor original</span>
              <span class="font-mono">{{ formatCurrencyArExact(purchase.saved_amount) }}</span>
            </div>
            <div
              v-if="purchase.refunded_amount > 0"
              class="flex items-center justify-between text-brand font-semibold"
            >
              <span>Monto reembolsado</span>
              <span class="font-mono">-{{ formatCurrencyArExact(purchase.refunded_amount) }}</span>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="flex flex-wrap items-center justify-end gap-2 px-6 py-4 border-t border-border-subtle bg-canvas/50">
          <button
            v-if="purchase.claim"
            type="button"
            class="h-9 px-4 rounded-[9px] border border-brand text-brand text-xs font-bold hover:bg-brand/5 transition-colors cursor-pointer"
            @click="emit('view-claim', purchase.claim.id); close()"
          >
            Ver reclamo #{{ purchase.claim.id }}
          </button>
          <button
            v-else-if="purchase.can_claim"
            type="button"
            class="h-9 px-4 rounded-[9px] border border-danger/40 text-danger text-xs font-bold hover:bg-danger/5 transition-colors cursor-pointer"
            @click="close(); emit('open-claim', purchase)"
          >
            Iniciar reclamo
          </button>
          <button
            type="button"
            class="h-9 px-5 rounded-[9px] bg-content-strong text-surface text-xs font-bold hover:opacity-90 transition-opacity cursor-pointer"
            @click="close"
          >
            Cerrar
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>

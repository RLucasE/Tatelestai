<script setup>
import { computed, onUnmounted, ref, watch } from 'vue';
import {
  formatCurrencyAr,
  formatCurrencyArExact,
  formatShortDate,
  formatShortDateTime,
} from '@/utils/customerHistoryHelpers';

const props = defineProps({
  claims: {
    type: Array,
    default: () => [],
  },
  counts: {
    type: Object,
    required: true,
  },
  statusFilter: {
    type: String,
    default: 'todos',
  },
  selectedClaimId: {
    type: [Number, String, null],
    default: null,
  },
  selectedClaim: {
    type: Object,
    default: null,
  },
  loadEvidenceUrl: {
    type: Function,
    required: true,
  },
});

const emit = defineEmits([
  'update:statusFilter',
  'select-claim',
  'view-purchase',
  'open-start-claim',
]);

const evidenceBlobs = ref({});
const loadingEvidences = ref(false);
const previewImage = ref(null);

const revokeAllBlobs = () => {
  Object.values(evidenceBlobs.value).forEach((url) => {
    if (url) URL.revokeObjectURL(url);
  });
  evidenceBlobs.value = {};
};

const loadSelectedClaimEvidences = async (claim) => {
  revokeAllBlobs();
  const list = claim?.evidences || [];
  if (list.length === 0) return;

  loadingEvidences.value = true;
  try {
    const entries = await Promise.all(
      list.map(async (ev) => {
        try {
          const objectUrl = await props.loadEvidenceUrl(ev.url);
          return [ev.id, objectUrl];
        } catch {
          return [ev.id, null];
        }
      })
    );
    evidenceBlobs.value = Object.fromEntries(entries);
  } finally {
    loadingEvidences.value = false;
  }
};

watch(
  () => props.selectedClaim?.id,
  () => {
    loadSelectedClaimEvidences(props.selectedClaim);
  },
  { immediate: true }
);

onUnmounted(() => {
  revokeAllBlobs();
});

const claimStatusPill = (claim) => {
  if (!claim) return { label: '—', cls: 'bg-surface-sunken text-content-secondary' };
  if (claim.status === 'approved') {
    return {
      label: claim.refund_amount > 0 ? 'Reembolso acreditado' : 'Aprobado',
      cls: 'bg-success/12 text-success border-success/25',
    };
  }
  if (claim.status === 'rejected') {
    return { label: 'Rechazado', cls: 'bg-danger/12 text-danger border-danger/25' };
  }
  if (claim.status === 'under_review') {
    return { label: 'En revisión por soporte', cls: 'bg-warning/15 text-brand border-warning/30' };
  }
  return { label: 'Pendiente de revisión', cls: 'bg-warning/15 text-brand border-warning/30' };
};

const timelineSteps = computed(() => {
  const c = props.selectedClaim;
  if (!c) return [];

  const steps = [
    {
      title: `Reclamo registrado el ${formatShortDateTime(c.created_at)}`,
      detail: `Motivo informado: ${c.reason_label || c.reason}.`,
      tone: 'done',
    },
  ];

  if (c.status === 'pending') {
    steps.push({
      title: 'En cola de revisión del equipo Tatelestai',
      detail: 'Nuestro equipo evaluará el caso y la evidencia adjunta a la brevedad.',
      tone: 'active',
    });
  } else if (c.status === 'under_review') {
    steps.push({
      title: 'En análisis por soporte',
      detail: 'Un administrador tomó el caso para verificar el pedido con el comercio.',
      tone: 'active',
    });
  } else if (c.status === 'approved') {
    steps.push({
      title: `Resolución favorable (${formatShortDateTime(c.reviewed_at || c.updated_at)})`,
      detail: c.resolution_notes || 'El reclamo fue aprobado tras revisar los antecedentes.',
      tone: 'success',
    });
    if (c.refund_amount > 0 || c.refunded_at) {
      steps.push({
        title: `Reembolso acreditado por ${formatCurrencyArExact(c.refund_amount || 0)}`,
        detail: c.refunded_at
          ? `Emitido el ${formatShortDateTime(c.refunded_at)}${c.gateway_refund_id ? ` • Ref. ${c.gateway_refund_id}` : ''}.`
          : 'Acreditado en tu medio de pago original.',
        tone: 'success',
      });
    }
  } else if (c.status === 'rejected') {
    steps.push({
      title: `Reclamo cerrado sin reembolso (${formatShortDateTime(c.reviewed_at || c.updated_at)})`,
      detail: c.resolution_notes || 'El caso fue cerrado tras la revisión del equipo de soporte.',
      tone: 'danger',
    });
  }

  return steps;
});

const filterChips = computed(() => [
  { key: 'todos', label: `Todos (${props.counts.todos})` },
  { key: 'en_revision', label: `En revisión (${props.counts.en_revision})` },
  { key: 'resueltos', label: `Resueltos (${props.counts.resueltos})` },
]);
</script>

<template>
  <div class="space-y-4">
    <!-- Estado vacío total -->
    <div
      v-if="counts.todos === 0"
      class="bg-surface border border-border-subtle rounded-[16px] p-10 text-center space-y-3"
    >
      <div class="w-12 h-12 rounded-full bg-surface-sunken text-content-secondary flex items-center justify-center mx-auto text-lg font-bold">
        ✓
      </div>
      <h3 class="text-lg font-bold text-content-strong font-heading">
        No tenés reclamos registrados
      </h3>
      <p class="text-xs sm:text-sm text-content-secondary max-w-md mx-auto">
        Si tuviste algún inconveniente con el contenido o retiro de un pack dentro de los últimos 14 días, podés iniciar un reclamo desde aquí.
      </p>
      <div class="pt-1">
        <button
          type="button"
          class="h-9 px-4 rounded-[10px] bg-brand hover:bg-brand-hover text-surface text-xs font-bold transition-colors cursor-pointer"
          @click="emit('open-start-claim')"
        >
          + Iniciar reclamo
        </button>
      </div>
    </div>

    <!-- Split Grid Figma 6120:3699 -->
    <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Columna Izquierda: Filtros + Lista -->
      <div class="lg:col-span-7 space-y-3">
        <!-- Chips de Filtro -->
        <div class="flex flex-wrap items-center gap-2">
          <button
            v-for="chip in filterChips"
            :key="chip.key"
            type="button"
            class="h-[34px] px-4 rounded-full text-[13px] transition-colors cursor-pointer"
            :class="
              statusFilter === chip.key
                ? 'bg-content-strong text-surface font-bold'
                : 'bg-surface border border-border-subtle text-content-strong font-medium hover:border-brand/40'
            "
            @click="emit('update:statusFilter', chip.key)"
          >
            {{ chip.label }}
          </button>
        </div>

        <div
          v-if="claims.length === 0"
          class="bg-surface border border-border-subtle rounded-[14px] p-8 text-center text-xs text-content-secondary"
        >
          No hay reclamos en este estado.
        </div>

        <!-- Tarjetas de reclamo -->
        <div v-else class="space-y-3">
          <button
            v-for="claim in claims"
            :key="claim.id"
            :data-history-claim-id="claim.id"
            type="button"
            class="w-full text-left bg-surface rounded-[14px] p-5 border transition-all cursor-pointer space-y-2.5"
            :class="
              Number(selectedClaim?.id) === Number(claim.id)
                ? 'border-brand ring-1 ring-brand/25 shadow-sm'
                : 'border-border-subtle hover:border-brand/40'
            "
            @click="emit('select-claim', claim.id)"
          >
            <!-- Top Row -->
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="font-mono font-bold text-content-strong">#R-{{ claim.id }}</span>
                <span class="text-content-muted">•</span>
                <span class="text-content-secondary">
                  Compra #{{ claim.sell_id }} • {{ claim.establishment?.name || 'Comercio' }}
                </span>
              </div>
              <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border"
                :class="claimStatusPill(claim).cls"
              >
                {{ claimStatusPill(claim).label }}
              </span>
            </div>

            <!-- Título y descripción -->
            <div class="space-y-1">
              <h3 class="text-base font-bold text-content-strong font-heading">
                {{ claim.reason_label || claim.reason }}
              </h3>
              <p class="text-[13px] text-content-secondary line-clamp-2 leading-relaxed">
                {{ claim.description }}
              </p>
            </div>

            <!-- Footer metadata -->
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs pt-1 text-content-muted">
              <span>
                Iniciado {{ formatShortDate(claim.created_at) }}
                <template v-if="claim.reviewed_at">
                  • Resuelto {{ formatShortDate(claim.reviewed_at) }}
                </template>
              </span>
              <span
                v-if="claim.status === 'approved' && claim.refund_amount > 0"
                class="font-mono font-bold text-success"
              >
                Reembolso: {{ formatCurrencyAr(claim.refund_amount) }}
              </span>
            </div>
          </button>
        </div>
      </div>

      <!-- Columna Derecha: Panel de Detalle -->
      <aside
        v-if="selectedClaim"
        class="lg:col-span-5 bg-surface border border-border-subtle rounded-[16px] p-6 space-y-5 lg:sticky lg:top-24 shadow-sm"
      >
        <!-- Header del detalle -->
        <div class="flex items-start justify-between gap-3">
          <div>
            <h2 class="text-lg font-extrabold text-content-strong font-heading">
              Detalle del reclamo #R-{{ selectedClaim.id }}
            </h2>
            <p class="text-xs text-content-secondary mt-0.5">
              Compra #{{ selectedClaim.sell_id }}
              <template v-if="selectedClaim.sell?.gross_amount != null">
                • Total original {{ formatCurrencyArExact(selectedClaim.sell.gross_amount) }}
              </template>
            </p>
          </div>
          <span
            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border shrink-0"
            :class="claimStatusPill(selectedClaim).cls"
          >
            {{ selectedClaim.status_label || claimStatusPill(selectedClaim).label }}
          </span>
        </div>

        <!-- SummaryKV -->
        <div class="rounded-[12px] bg-surface-sunken p-3.5 space-y-2 text-xs">
          <div class="flex items-center justify-between gap-3">
            <span class="text-content-muted">Comercio</span>
            <span class="font-semibold text-content-strong text-right">
              {{ selectedClaim.establishment?.name || 'Comercio adherido' }}
            </span>
          </div>
          <div class="flex items-center justify-between gap-3">
            <span class="text-content-muted">Motivo</span>
            <span class="font-semibold text-content-strong text-right">
              {{ selectedClaim.reason_label || selectedClaim.reason }}
            </span>
          </div>
          <div class="flex items-center justify-between gap-3">
            <span class="text-content-muted">Resolución</span>
            <span class="font-semibold text-content-strong text-right">
              {{
                selectedClaim.status === 'approved' && selectedClaim.refund_amount > 0
                  ? `Reembolso ${formatCurrencyArExact(selectedClaim.refund_amount)}`
                  : selectedClaim.status_label || claimStatusPill(selectedClaim).label
              }}
            </span>
          </div>
          <div v-if="selectedClaim.gateway_refund_id" class="flex items-center justify-between gap-3">
            <span class="text-content-muted">Comprobante</span>
            <span class="font-mono font-semibold text-content-strong text-right">
              {{ selectedClaim.gateway_refund_id }}
            </span>
          </div>
        </div>

        <!-- Tu comentario + Evidencias -->
        <div class="space-y-2">
          <span class="text-xs font-bold text-content-strong block">Tu comentario</span>
          <p class="text-[13px] text-content-secondary leading-relaxed">
            “{{ selectedClaim.description }}”
          </p>

          <!-- Evidencias adjuntas reales -->
          <div v-if="selectedClaim.evidences?.length" class="pt-1 space-y-2">
            <div class="flex flex-wrap gap-2">
              <button
                v-for="ev in selectedClaim.evidences"
                :key="ev.id"
                type="button"
                class="group relative overflow-hidden rounded-[8px] border border-border-subtle bg-surface-sunken px-2.5 py-1.5 text-[11px] font-semibold text-brand hover:border-brand transition-colors cursor-pointer flex items-center gap-1.5"
                @click="previewImage = evidenceBlobs[ev.id] ? { url: evidenceBlobs[ev.id], name: ev.original_name } : null"
              >
                <img
                  v-if="evidenceBlobs[ev.id]"
                  :src="evidenceBlobs[ev.id]"
                  :alt="ev.original_name"
                  class="w-5 h-5 rounded object-cover"
                />
                <span>{{ ev.original_name || `Evidencia #${ev.id}` }}</span>
              </button>
            </div>
            <p v-if="loadingEvidences" class="text-[11px] text-content-muted">
              Cargando adjuntos...
            </p>
          </div>
        </div>

        <hr class="border-border-subtle" />

        <!-- Seguimiento de resolución -->
        <div class="space-y-3">
          <span class="text-xs font-bold text-content-strong block">Seguimiento de resolución</span>
          <ol class="space-y-3">
            <li v-for="(step, idx) in timelineSteps" :key="idx" class="flex items-start gap-2.5">
              <span
                class="w-2.5 h-2.5 rounded-full mt-1 shrink-0"
                :class="
                  step.tone === 'success'
                    ? 'bg-success'
                    : step.tone === 'danger'
                      ? 'bg-danger'
                      : step.tone === 'active'
                        ? 'bg-brand-light'
                        : 'bg-brand'
                "
              ></span>
              <div class="space-y-0.5 text-xs">
                <div class="font-bold text-content-strong">{{ step.title }}</div>
                <p class="text-content-secondary leading-relaxed">{{ step.detail }}</p>
              </div>
            </li>
          </ol>
        </div>

        <!-- Acciones -->
        <div class="pt-2 border-t border-border-subtle flex items-center justify-end">
          <button
            type="button"
            class="h-[34px] px-4 rounded-[9px] bg-surface border border-border-subtle hover:border-brand text-xs font-semibold text-content-strong transition-colors cursor-pointer"
            @click="emit('view-purchase', selectedClaim.sell_id)"
          >
            Ver compra #{{ selectedClaim.sell_id }}
          </button>
        </div>
      </aside>
    </div>

    <!-- Lightbox simple para evidencia fotográfica -->
    <Teleport to="body">
      <div
        v-if="previewImage"
        class="fixed inset-0 z-50 bg-surface-darkest/75 flex items-center justify-center p-4"
        @click.self="previewImage = null"
      >
        <div class="bg-surface rounded-[16px] p-3 max-w-2xl w-full space-y-2 shadow-card">
          <div class="flex items-center justify-between px-2 py-1">
            <span class="text-xs font-bold text-content-strong truncate">{{ previewImage.name }}</span>
            <button
              type="button"
              class="text-xs font-bold text-content-secondary hover:text-content-strong cursor-pointer"
              @click="previewImage = null"
            >
              Cerrar ✕
            </button>
          </div>
          <img
            :src="previewImage.url"
            :alt="previewImage.name"
            class="w-full max-h-[75vh] object-contain rounded-[10px] bg-canvas"
          />
        </div>
      </div>
    </Teleport>
  </div>
</template>

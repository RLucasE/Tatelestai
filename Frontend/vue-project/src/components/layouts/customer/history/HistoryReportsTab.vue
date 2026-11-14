<script setup>
import { computed, ref } from 'vue';
import { formatCurrencyAr } from '@/utils/customerHistoryHelpers';

const props = defineProps({
  analytics: {
    type: Object,
    required: true,
  },
  granularity: {
    type: String,
    default: 'semanas',
  },
  year: {
    type: Number,
    required: true,
  },
});

const hoveredKey = ref(null);

const chartHeading = computed(() => {
  if (props.granularity === 'meses') {
    return {
      title: `Evolución de gasto mensual (${props.year})`,
      subtitle: 'Comparativa mes a mes entre lo abonado y lo ahorrado rescatando packs',
      horizon1Label: 'Este mes',
      horizon2Label: 'Promedio mensual',
      horizon3Label: `Acumulado ${props.year}`,
    };
  }
  if (props.granularity === 'anio') {
    return {
      title: 'Evolución de gasto anual',
      subtitle: 'Total abonado y ahorro acumulado por cada año con actividad',
      horizon1Label: props.analytics.horizons.latestLabel || 'Último año',
      horizon2Label: 'Promedio anual',
      horizon3Label: 'Total histórico',
    };
  }
  return {
    title: 'Evolución de gasto semanal',
    subtitle: `Últimas 8 semanas de ${props.year} — comparativa entre lo abonado y lo ahorrado`,
    horizon1Label: 'Esta semana / última',
    horizon2Label: 'Promedio semanal',
    horizon3Label: `Acumulado ${props.year}`,
  };
});

const barHeightPercent = (value) => {
  const max = props.analytics.maxChartValue || 1;
  if (!value || value <= 0) return '6px';
  const pct = Math.max(8, Math.round((Number(value) / max) * 100));
  return `${pct}%`;
};

const activeHoveredBucket = computed(() => {
  if (!hoveredKey.value) return null;
  return props.analytics.buckets.find((b) => b.key === hoveredKey.value) || null;
});
</script>

<template>
  <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <!-- Card Izquierda: Evolución de gasto (Figma 6120:3851) -->
    <section class="xl:col-span-7 bg-surface border border-border-subtle rounded-[16px] p-6 space-y-5 shadow-sm">
      <!-- Header + Leyenda -->
      <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
          <h2 class="text-base sm:text-lg font-bold text-content-strong font-heading">
            {{ chartHeading.title }}
          </h2>
          <p class="text-xs text-content-secondary mt-0.5">
            {{ chartHeading.subtitle }}
          </p>
        </div>

        <div class="flex items-center gap-4 text-xs font-medium text-content-secondary">
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-brand"></span>
            Gastado
          </span>
          <span class="inline-flex items-center gap-1.5">
            <span class="w-2.5 h-2.5 rounded-full bg-success/40 border border-success/50"></span>
            Ahorrado
          </span>
        </div>
      </div>

      <!-- Tooltip de inspección puntual -->
      <div class="min-h-[24px] flex items-center justify-between text-xs bg-canvas/60 rounded-[8px] px-3 py-1">
        <template v-if="activeHoveredBucket">
          <span class="font-bold text-content-strong">{{ activeHoveredBucket.fullLabel }}</span>
          <div class="flex items-center gap-4 font-mono">
            <span class="text-brand font-bold">Gastado: {{ formatCurrencyAr(activeHoveredBucket.spent) }}</span>
            <span class="text-success font-bold">Ahorrado: {{ formatCurrencyAr(activeHoveredBucket.saved) }}</span>
            <span class="text-content-secondary">{{ activeHoveredBucket.packs }} packs</span>
          </div>
        </template>
        <span v-else class="text-content-muted">
          Pasá el mouse sobre una barra para ver el detalle exacto de ese período.
        </span>
      </div>

      <!-- Gráfico de Barras Pareadas -->
      <div class="h-56 flex items-end gap-2 sm:gap-3 pt-4 pb-1 border-b border-border-subtle/70">
        <div
          v-for="bucket in analytics.buckets"
          :key="bucket.key"
          class="flex-1 min-w-0 h-full flex flex-col justify-end items-center gap-2 group cursor-pointer"
          @mouseenter="hoveredKey = bucket.key"
          @mouseleave="hoveredKey = null"
        >
          <!-- Par de barras -->
          <div class="w-full flex-1 flex items-end justify-center gap-1 sm:gap-1.5 px-0.5">
            <div
              class="w-3 sm:w-4 rounded-t-[6px] transition-all duration-300"
              :class="
                bucket.isCurrent
                  ? 'bg-brand shadow-sm'
                  : bucket.spent > 0
                    ? 'bg-brand/80 group-hover:bg-brand'
                    : 'bg-border-subtle/60'
              "
              :style="{ height: barHeightPercent(bucket.spent) }"
              :title="`Gastado: ${formatCurrencyAr(bucket.spent)}`"
            ></div>
            <div
              class="w-3 sm:w-4 rounded-t-[6px] transition-all duration-300"
              :class="
                bucket.saved > 0
                  ? 'bg-success/35 border-t border-x border-success/40 group-hover:bg-success/55'
                  : 'bg-border-subtle/40'
              "
              :style="{ height: barHeightPercent(bucket.saved) }"
              :title="`Ahorrado: ${formatCurrencyAr(bucket.saved)}`"
            ></div>
          </div>

          <!-- Etiqueta del período -->
          <span
            class="text-[11px] truncate max-w-full"
            :class="bucket.isCurrent ? 'font-bold text-content-strong' : 'text-content-muted'"
          >
            {{ bucket.label }}
          </span>
        </div>
      </div>

      <!-- HorizonsStrip: 3 tarjetas métricas reales -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
        <div class="rounded-[12px] bg-surface-sunken px-4 py-3.5 space-y-1">
          <span class="text-[11px] text-content-muted font-medium block">
            {{ chartHeading.horizon1Label }}
          </span>
          <div class="text-lg font-mono font-bold text-content-strong tabular-nums">
            {{
              granularity === 'meses'
                ? formatCurrencyAr(analytics.horizons.thisMonthSpent)
                : formatCurrencyAr(analytics.horizons.latestSpent)
            }}
          </div>
          <span class="text-[11px] font-semibold text-success block">
            <template v-if="granularity === 'meses'">
              {{ analytics.horizons.thisMonthOrders }} compras en el mes
            </template>
            <template v-else>
              {{ analytics.horizons.latestPacks }} packs en el período
            </template>
          </span>
        </div>

        <div class="rounded-[12px] bg-surface-sunken px-4 py-3.5 space-y-1">
          <span class="text-[11px] text-content-muted font-medium block">
            {{ chartHeading.horizon2Label }}
          </span>
          <div class="text-lg font-mono font-bold text-content-strong tabular-nums">
            {{ formatCurrencyAr(analytics.horizons.averagePerActiveBucket) }}
          </div>
          <span class="text-[11px] text-content-secondary block">
            {{ analytics.horizons.activeBucketCount }} períodos con compras
          </span>
        </div>

        <div class="rounded-[12px] bg-surface-sunken px-4 py-3.5 space-y-1">
          <span class="text-[11px] text-content-muted font-medium block">
            {{ chartHeading.horizon3Label }}
          </span>
          <div class="text-lg font-mono font-bold text-content-strong tabular-nums">
            {{ formatCurrencyAr(analytics.totalSpent) }}
          </div>
          <span class="text-[11px] font-semibold text-success block">
            <template v-if="analytics.totalSaved > 0">
              Ahorraste {{ formatCurrencyAr(analytics.totalSaved) }}
              <template v-if="analytics.savingsPct > 0">({{ analytics.savingsPct }}%)</template>
            </template>
            <template v-else>
              {{ analytics.totalPacks }} packs rescatados
            </template>
          </span>
        </div>
      </div>
    </section>

    <!-- Card Derecha: ¿En qué gastaste? + Top Comercios -->
    <section class="xl:col-span-5 bg-surface border border-border-subtle rounded-[16px] p-6 space-y-5 shadow-sm">
      <div>
        <h2 class="text-base sm:text-lg font-bold text-content-strong font-heading">
          ¿En qué gastaste?
        </h2>
        <p class="text-xs text-content-secondary mt-0.5">
          Distribución real según el rubro de cada establecimiento
        </p>
      </div>

      <div v-if="analytics.categoryBreakdown.length === 0" class="py-4 text-xs text-content-secondary">
        Todavía no tenés compras completadas en este período para calcular categorías.
      </div>

      <div v-else class="space-y-3.5">
        <div
          v-for="(cat, idx) in analytics.categoryBreakdown"
          :key="cat.name"
          class="space-y-1.5"
        >
          <div class="flex items-center justify-between gap-2 text-[13px]">
            <span class="font-medium text-content-strong truncate">{{ cat.name }}</span>
            <span class="font-mono text-xs text-content-strong shrink-0">
              {{ formatCurrencyAr(cat.spent) }} ({{ cat.percent }}%)
            </span>
          </div>
          <div class="h-2 w-full rounded-full bg-surface-sunken overflow-hidden">
            <div
              class="h-full rounded-full transition-all duration-500"
              :class="
                idx === 0
                  ? 'bg-brand'
                  : idx === 1
                    ? 'bg-brand-light'
                    : idx === 2
                      ? 'bg-success'
                      : 'bg-content-secondary'
              "
              :style="{ width: `${Math.max(4, cat.percent)}%` }"
            ></div>
          </div>
        </div>
      </div>

      <hr class="border-border-subtle" />

      <div class="space-y-3">
        <h3 class="text-sm font-bold text-content-strong font-heading">
          Comercios donde más rescataste
        </h3>

        <div v-if="analytics.topEstablishments.length === 0" class="text-xs text-content-secondary">
          Aún no hay comercios registrados en este período.
        </div>

        <ul v-else class="space-y-2.5">
          <li
            v-for="(store, idx) in analytics.topEstablishments"
            :key="store.id"
            class="flex items-center justify-between gap-3 text-xs"
          >
            <div class="flex items-center gap-2.5 min-w-0">
              <span
                class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0"
                :class="
                  idx === 0
                    ? 'bg-brand/15 text-brand'
                    : idx === 1
                      ? 'bg-warning/20 text-brand-light'
                      : 'bg-surface-sunken text-content-secondary'
                "
              >
                #{{ idx + 1 }}
              </span>
              <div class="min-w-0">
                <div class="font-bold text-content-strong truncate">{{ store.name }}</div>
                <div class="text-[11px] text-content-muted">
                  {{ store.orders }} {{ store.orders === 1 ? 'compra' : 'compras' }} • {{ store.packs }} packs
                </div>
              </div>
            </div>
            <span class="font-mono font-bold text-content-strong shrink-0">
              {{ formatCurrencyAr(store.spent) }}
            </span>
          </li>
        </ul>
      </div>
    </section>
  </div>
</template>

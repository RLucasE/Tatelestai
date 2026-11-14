<script setup>
import { computed } from 'vue';

const props = defineProps({
  establishment: {
    type: Object,
    required: true,
  },
  typeName: {
    type: String,
    default: '',
  },
  category: {
    type: String,
    default: '',
  },
  name: {
    type: String,
    default: '',
  },
  address: {
    type: String,
    default: '',
  },
  phone: {
    type: String,
    default: '',
  },
  stats: {
    type: Object,
    default: () => ({}),
  },
});

const storeName = computed(
  () => props.name || props.establishment?.name || 'Mi Establecimiento'
);
const resolvedAddress = computed(
  () => props.address || props.establishment?.address || 'Dirección no registrada'
);
const resolvedPhone = computed(
  () => props.phone || props.establishment?.phone || ''
);
const resolvedCategory = computed(
  () =>
    props.category ||
    props.typeName ||
    props.establishment?.establishment_type?.name ||
    'Comercio Gastronómico'
);
const description = computed(
  () => props.establishment?.description || ''
);
const schedule = computed(() => props.establishment?.schedule || props.establishment?.schedules || '');

const recentRating = computed(() => {
  const val = props.stats?.recent_rating_average ?? props.establishment?.recent_rating_average;
  return val != null ? Number(val).toFixed(1) : null;
});
const recentCount = computed(() => props.stats?.recent_reviews_count ?? props.stats?.recent_sales_count ?? props.establishment?.recent_reviews_count ?? 0);
const historicalRating = computed(() => {
  const val = props.stats?.rating_average ?? props.establishment?.rating_average;
  return val != null ? Number(val).toFixed(1) : null;
});
const historicalCount = computed(() => props.stats?.total_reviews_count ?? props.establishment?.reviews_count ?? 0);
const completedRate = computed(() => props.stats?.completion_rate ?? props.establishment?.completion_rate ?? null);
const totalSales = computed(() => props.stats?.total_sales_count ?? props.establishment?.sales_count ?? 0);
</script>

<template>
  <div class="flex flex-col gap-5 pt-2 pb-7 border-b border-border-subtle">
    <!-- Información del Establecimiento -->
    <div class="flex flex-col gap-3">
      <!-- TitleAndBadgesRow -->
      <div class="flex items-center gap-3.5 flex-wrap">
        <h2 class="text-[26px] sm:text-[30px] font-bold text-content leading-tight">
          {{ storeName }}
        </h2>

        <span
          class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-surface border border-border-subtle text-[13px] font-medium text-content"
        >
          {{ resolvedCategory }}
        </span>
      </div>

      <!-- ContactMetadataRow -->
      <div class="flex items-center gap-2.5 flex-wrap text-[13px]">
        <span class="font-medium text-content">{{ resolvedAddress }}</span>
        <template v-if="schedule">
          <span class="text-content-muted">•</span>
          <span class="text-content-secondary">{{ schedule }}</span>
        </template>
        <template v-if="resolvedPhone">
          <span class="text-content-muted">•</span>
          <span class="text-content-muted">{{ resolvedPhone }}</span>
        </template>
      </div>

      <!-- StoreDescription -->
      <p v-if="description" class="text-[14px] text-content-secondary leading-relaxed">
        {{ description }}
      </p>
      <p v-else class="text-[13px] text-content-muted italic">
        Sin descripción comercial cargada aún.
      </p>
    </div>

    <!-- HorizontalHairline -->
    <div class="h-px w-full bg-border-subtle"></div>

    <!-- Credibilidad del Establecimiento -->
    <div class="flex flex-col gap-[18px]">
      <!-- RatingsComparisonRow -->
      <div class="flex items-center gap-9 flex-wrap">
        <!-- Block_ReseñasRecientes -->
        <div class="flex flex-col gap-1.5">
          <span class="text-[11px] font-semibold uppercase tracking-wider text-content-muted">
            RESEÑAS RECIENTES (30 DÍAS)
          </span>
          <div class="flex items-center gap-2">
            <template v-if="recentRating">
              <div class="flex items-center gap-1 text-warning">
                <span class="text-sm font-bold text-content">★ {{ recentRating }}</span>
              </div>
              <span class="text-[12px] text-content-secondary">
                {{ recentCount }} {{ recentCount === 1 ? 'compra' : 'compras' }}
              </span>
            </template>
            <span v-else class="text-[12px] text-content-secondary">Sin reseñas recientes</span>
          </div>
        </div>

        <!-- Block_ReseñasHistóricas -->
        <div class="flex flex-col gap-1.5">
          <span class="text-[11px] font-semibold uppercase tracking-wider text-content-muted">
            HISTÓRICO GLOBAL
          </span>
          <div class="flex items-center gap-2">
            <template v-if="historicalRating">
              <div class="flex items-center gap-1 text-warning">
                <span class="text-sm font-bold text-content">★ {{ historicalRating }}</span>
              </div>
              <span class="text-[12px] text-content-secondary">
                {{ historicalCount }} {{ historicalCount === 1 ? 'opinión' : 'opiniones' }}
              </span>
            </template>
            <span v-else class="text-[12px] text-content-secondary">Sin reseñas aún</span>
          </div>
        </div>
      </div>

      <!-- TrustBadgesRow -->
      <div class="flex items-center gap-2.5 flex-wrap">
        <span
          v-if="completedRate !== null"
          class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-surface border border-border-subtle text-[13px] font-medium text-content"
        >
          {{ completedRate }}% completadas
        </span>
        <span
          class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-rescue border border-rescue text-[13px] font-medium text-content"
        >
          {{ totalSales }} {{ totalSales === 1 ? 'venta realizada' : 'ventas realizadas' }}
        </span>
      </div>
    </div>
  </div>
</template>

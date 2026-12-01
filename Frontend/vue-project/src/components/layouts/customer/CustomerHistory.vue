<script setup>
import { computed, nextTick, onMounted, onUnmounted, shallowRef, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { useNotificationStore } from '@/stores/notifications';
import { formatCurrencyAr } from '@/utils/customerHistoryHelpers';
import { useCustomerHistory } from '@/composables/useCustomerHistory';
import QuickRatingModal from '@/components/common/QuickRatingModal.vue';
import PurchaseClaimModal from '@/components/common/PurchaseClaimModal.vue';
import HistoryPurchaseCard from './history/HistoryPurchaseCard.vue';
import HistoryReceiptModal from './history/HistoryReceiptModal.vue';
import HistoryClaimsTab from './history/HistoryClaimsTab.vue';
import HistoryRefundsTab from './history/HistoryRefundsTab.vue';
import HistoryReportsTab from './history/HistoryReportsTab.vue';
import StartClaimSelectorModal from './history/StartClaimSelectorModal.vue';

const route = useRoute();
const router = useRouter();
const notificationStore = useNotificationStore();

const {
  claimWindowDays,
  purchases,
  claims,
  loading,
  error,
  activeTab,
  searchQuery,
  purchaseStatusFilter,
  periodFilter,
  sortBy,
  claimStatusFilter,
  selectedClaimId,
  refundYearFilter,
  reportGranularity,
  reportYear,
  purchaseCounts,
  filteredPurchases,
  purchasesHeaderStats,
  claimablePurchases,
  claimCounts,
  filteredClaims,
  selectedClaim,
  refunds,
  availableYears,
  filteredRefunds,
  totalRefundedFiltered,
  spendingAnalytics,
  fetchHistory,
  exportReportCsv,
  fetchClaimEvidenceUrl,
} = useCustomerHistory();

// Modales
const showReceiptModal = shallowRef(false);
const selectedReceiptPurchase = ref(null);

const showRatingModal = shallowRef(false);
const selectedRatingPurchase = ref(null);
const initialRatingValue = shallowRef(0);

const showClaimModal = shallowRef(false);
const selectedClaimPurchase = ref(null);

const showStartClaimSelector = shallowRef(false);

// Resaltado temporal al navegar desde notificaciones o acciones cruzadas
const highlightedSellId = shallowRef(null);
const highlightedClaimId = shallowRef(null);
let highlightTimer = null;

const clearHighlightLater = () => {
  if (highlightTimer) clearTimeout(highlightTimer);
  highlightTimer = setTimeout(() => {
    highlightedSellId.value = null;
    highlightedClaimId.value = null;
  }, 5500);
};

const VALID_TABS = ['compras', 'reclamos', 'reembolsos', 'reportes'];

const subTabs = computed(() => [
  { key: 'compras', label: `Compras (${purchases.value.length})` },
  { key: 'reclamos', label: `Reclamos (${claims.value.length})` },
  { key: 'reembolsos', label: `Reembolsos (${refunds.value.length})` },
  { key: 'reportes', label: 'Reportes de gasto' },
]);

const headerSubtitle = computed(() => {
  switch (activeTab.value) {
    case 'reclamos':
      return 'Gestioná reclamos por faltantes, calidad o cancelaciones y seguí su resolución paso a paso.';
    case 'reembolsos':
      return 'Revisá todas las devoluciones acreditadas o en curso hacia tu medio de pago.';
    case 'reportes':
      return 'Visualizá cuánto gastaste y cuánto ahorraste rescatando packs por semanas, meses o año.';
    default:
      return 'Consultá todas tus compras anteriores, comprobantes digitales, reclamos y resumen de actividad.';
  }
});

const purchaseStatusChips = computed(() => [
  { key: 'todas', label: `Todas (${purchaseCounts.value.todas})` },
  { key: 'retiradas', label: `Retiradas (${purchaseCounts.value.retiradas})` },
  { key: 'reembolsadas', label: `Reembolsadas (${purchaseCounts.value.reembolsadas})` },
  { key: 'con_reclamo', label: `Con reclamo (${purchaseCounts.value.con_reclamo})` },
]);

const periodOptions = [
  { value: '30', label: 'Últimos 30 días' },
  { value: '90', label: 'Últimos 90 días' },
  { value: '365', label: 'Último año' },
  { value: 'all', label: 'Todo el historial' },
];

const sortOptions = [
  { value: 'picked_up_recent', label: 'Hora de retiro (más reciente)' },
  { value: 'recent', label: 'Fecha de compra (más reciente)' },
  { value: 'price_desc', label: 'Mayor importe' },
  { value: 'price_asc', label: 'Menor importe' },
];

const granularityOptions = [
  { key: 'semanas', label: 'Semanas' },
  { key: 'meses', label: 'Meses' },
  { key: 'anio', label: 'Año' },
];

const periodSummaryLabel = computed(() => {
  switch (periodFilter.value) {
    case '30':
      return 'en los últimos 30 días';
    case '90':
      return 'en los últimos 90 días';
    case '365':
      return 'en el último año';
    default:
      return 'en total';
  }
});

const selectSubTab = (tabKey) => {
  if (!VALID_TABS.includes(tabKey)) return;
  activeTab.value = tabKey;
  router.replace({
    path: '/customer/history',
    query: tabKey === 'compras' ? {} : { tab: tabKey },
  });
};

const focusItemInView = async ({ tab, sell_id, claim_id } = {}) => {
  if (tab && VALID_TABS.includes(tab)) {
    activeTab.value = tab;
  } else if (claim_id && !tab) {
    activeTab.value = 'reclamos';
  }

  const parsedClaimId = claim_id ? Number(claim_id) : null;
  const parsedSellId = sell_id ? Number(sell_id) : null;

  if (parsedClaimId) {
    claimStatusFilter.value = 'todos';
    selectedClaimId.value = parsedClaimId;
    highlightedClaimId.value = parsedClaimId;
  }

  if (parsedSellId) {
    // Asegurar que filtros de Compras o Reembolsos no oculten la orden enfocada
    purchaseStatusFilter.value = 'todas';
    periodFilter.value = 'all';
    searchQuery.value = '';
    refundYearFilter.value = 'all';
    highlightedSellId.value = parsedSellId;
  }

  await nextTick();

  let selector = null;
  if (activeTab.value === 'reclamos' && parsedClaimId) {
    selector = `[data-history-claim-id="${parsedClaimId}"]`;
  } else if (activeTab.value === 'reembolsos') {
    selector = parsedClaimId
      ? `[data-refund-claim-id="${parsedClaimId}"]`
      : parsedSellId
        ? `[data-refund-sell-id="${parsedSellId}"]`
        : null;
  } else if (parsedSellId) {
    selector = `[data-history-sell-id="${parsedSellId}"]`;
  }

  if (selector) {
    const el = document.querySelector(selector);
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
  }

  if (parsedClaimId || parsedSellId) {
    clearHighlightLater();
  }
};

// Acciones desde subcomponentes
const openReceiptForPurchase = (purchase) => {
  selectedReceiptPurchase.value = purchase;
  showReceiptModal.value = true;
};

const openReceiptBySellId = (sellId) => {
  const found = purchases.value.find((p) => Number(p.sell_id) === Number(sellId));
  if (found) {
    openReceiptForPurchase(found);
  } else {
    focusItemInView({ tab: 'compras', sell_id: sellId });
  }
};

const openRatingForPurchase = (purchase, rating = 0) => {
  selectedRatingPurchase.value = purchase;
  initialRatingValue.value = rating;
  showRatingModal.value = true;
};

const openClaimForPurchase = (purchase) => {
  selectedClaimPurchase.value = purchase;
  showClaimModal.value = true;
};

const jumpToClaim = (claimId) => {
  focusItemInView({ tab: 'reclamos', claim_id: claimId });
};

const jumpToRefund = (sellId) => {
  focusItemInView({ tab: 'reembolsos', sell_id: sellId });
};

const jumpToPurchase = (sellId) => {
  focusItemInView({ tab: 'compras', sell_id: sellId });
};

const handleRatingSubmitted = async ({ sellId, rating }) => {
  const target = purchases.value.find((p) => Number(p.sell_id) === Number(sellId));
  if (target) {
    target.is_reviewed = true;
    target.user_rating = rating;
    target.can_review = false;
  }
  await fetchHistory(true);
};

const handleClaimSubmitted = async (newClaim) => {
  await fetchHistory(true);
  if (newClaim?.id) {
    focusItemInView({ tab: 'reclamos', claim_id: newClaim.id });
  }
};

// Sincronización con query de URL y notificaciones en tiempo real
watch(
  () => [route.query.tab, route.query.sell_id, route.query.claim_id],
  ([tab, sellId, claimId]) => {
    focusItemInView({ tab, sell_id: sellId, claim_id: claimId });
  }
);

watch(
  () => notificationStore.focusRequest,
  async (req) => {
    if (req?.path === '/customer/history') {
      await fetchHistory(true);
      await focusItemInView({
        tab: req.tab,
        sell_id: req.sell_id,
        claim_id: req.claim_id,
      });
    }
  }
);

watch(
  () => notificationStore.lastOrderEvent,
  (event) => {
    if (!event) return;
    if (
      ['order_picked_up', 'claim_approved', 'claim_rejected', 'cancelled_by_seller'].includes(
        event.event_type
      )
    ) {
      fetchHistory(true);
    }
  }
);

onMounted(async () => {
  await fetchHistory();
  await focusItemInView({
    tab: route.query.tab,
    sell_id: route.query.sell_id,
    claim_id: route.query.claim_id,
  });
});

onUnmounted(() => {
  if (highlightTimer) clearTimeout(highlightTimer);
});
</script>

<template>
  <div class="customer-history-page min-h-screen bg-canvas text-content">
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 py-8 sm:py-9 space-y-5">
      <!-- 1. HeaderSection (Figma 6120:3484) -->
      <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="space-y-1.5">
          <div class="text-[11px] font-bold uppercase tracking-[0.14em] text-content-muted">
            MI CUENTA &nbsp;›&nbsp; HISTORIAL
          </div>
          <h1 class="text-2xl sm:text-[30px] font-extrabold text-content-strong tracking-tight font-heading leading-tight">
            Historial
          </h1>
          <p class="text-xs sm:text-sm text-content-secondary">
            {{ headerSubtitle }}
          </p>
        </div>

        <!-- Acción contextual del header según subpestaña activa -->
        <div class="flex flex-wrap items-center gap-3 shrink-0">
          <!-- Tab Reclamos: + Iniciar reclamo -->
          <button
            v-if="activeTab === 'reclamos'"
            type="button"
            class="h-[38px] px-4 rounded-[10px] bg-brand hover:bg-brand-hover text-surface text-[13px] font-bold shadow-sm transition-colors cursor-pointer"
            @click="showStartClaimSelector = true"
          >
            + Iniciar reclamo
          </button>

          <!-- Tab Reembolsos: selector de año -->
          <div v-else-if="activeTab === 'reembolsos'" class="flex items-center gap-2">
            <select
              v-model="refundYearFilter"
              aria-label="Filtrar reembolsos por año"
              class="h-9 px-3.5 rounded-[10px] bg-surface border border-border-subtle text-xs font-semibold text-content-strong focus:outline-none focus:border-brand cursor-pointer"
            >
              <option value="all">Todos los años</option>
              <option v-for="yr in availableYears" :key="yr" :value="yr">
                Año {{ yr }}
              </option>
            </select>
          </div>

          <!-- Tab Reportes de gasto: selector Semanas | Meses | Año + selector de año -->
          <div v-else-if="activeTab === 'reportes'" class="flex flex-wrap items-center gap-2.5">
            <div class="inline-flex items-center p-[3px] rounded-[10px] bg-surface-sunken border border-border-subtle/70">
              <button
                v-for="opt in granularityOptions"
                :key="opt.key"
                type="button"
                class="h-[30px] px-3.5 rounded-[7px] text-xs transition-all cursor-pointer"
                :class="
                  reportGranularity === opt.key
                    ? 'bg-surface text-content-strong font-bold shadow-xs'
                    : 'text-content-secondary font-medium hover:text-content-strong'
                "
                @click="reportGranularity = opt.key"
              >
                {{ opt.label }}
              </button>
            </div>

            <select
              v-if="reportGranularity !== 'anio'"
              v-model="reportYear"
              aria-label="Año del reporte"
              class="h-9 px-3.5 rounded-[10px] bg-surface border border-border-subtle text-xs font-semibold text-content-strong focus:outline-none focus:border-brand cursor-pointer"
            >
              <option v-for="yr in availableYears" :key="yr" :value="yr">
                {{ yr }}
              </option>
            </select>
          </div>
        </div>
      </header>

      <!-- 2. SubTabsRow -->
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <!-- HistorialSubTabs -->
        <nav
          aria-label="Secciones del historial"
          class="inline-flex flex-wrap items-center gap-1.5 p-[5px] rounded-[12px] bg-surface-sunken w-fit max-w-full"
        >
          <button
            v-for="tab in subTabs"
            :key="tab.key"
            type="button"
            class="h-9 px-4 rounded-[9px] text-[13px] transition-all cursor-pointer"
            :class="
              activeTab === tab.key
                ? 'bg-surface text-content-strong font-bold shadow-xs'
                : 'text-content-secondary font-medium hover:text-content-strong'
            "
            @click="selectSubTab(tab.key)"
          >
            {{ tab.label }}
          </button>
        </nav>

        <!-- Hint / Resumen derecho contextual -->
        <div class="flex flex-wrap items-center gap-2.5 text-xs">
          <template v-if="activeTab === 'compras'">
            <span class="text-content-secondary">
              {{ purchasesHeaderStats.count }}
              {{ purchasesHeaderStats.count === 1 ? 'compra' : 'compras' }}
              {{ periodSummaryLabel }}
            </span>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-success/12 text-success font-bold tabular-nums">
              Total: {{ formatCurrencyAr(purchasesHeaderStats.totalSpent) }}
              <template v-if="purchasesHeaderStats.totalSaved > 0">
                &nbsp;•&nbsp; Ahorro: {{ formatCurrencyAr(purchasesHeaderStats.totalSaved) }}
              </template>
            </span>
          </template>

          <span v-else-if="activeTab === 'reclamos'" class="text-content-secondary">
            Plazo de cobertura: hasta {{ claimWindowDays }} días posteriores a la compra
          </span>

          <span v-else-if="activeTab === 'reembolsos'" class="text-content-secondary">
            Todos los reembolsos se acreditan automáticamente al medio de pago original.
          </span>

          <button
            v-else-if="activeTab === 'reportes'"
            type="button"
            :disabled="purchases.length === 0"
            class="h-[34px] px-3.5 rounded-[9px] bg-surface border border-border-subtle hover:border-brand text-xs font-semibold text-content-strong transition-colors disabled:opacity-50 cursor-pointer"
            @click="exportReportCsv"
          >
            Exportar resumen
          </button>
        </div>
      </div>

      <!-- Error global -->
      <div
        v-if="error"
        class="bg-danger/10 border border-danger/30 text-danger rounded-[14px] px-4 py-3 text-xs sm:text-sm font-medium flex items-center justify-between gap-3"
      >
        <span>{{ error }}</span>
        <button
          type="button"
          class="px-3 py-1 rounded-lg bg-danger/15 hover:bg-danger/25 text-xs font-bold cursor-pointer"
          @click="fetchHistory()"
        >
          Reintentar
        </button>
      </div>

      <!-- Loading Skeletons -->
      <div v-if="loading" class="space-y-3">
        <div
          v-for="n in 3"
          :key="n"
          class="bg-surface border border-border-subtle rounded-[14px] p-5 animate-pulse space-y-3"
        >
          <div class="h-3.5 bg-surface-sunken rounded w-1/4"></div>
          <div class="h-5 bg-surface-sunken rounded w-1/2"></div>
          <div class="h-3.5 bg-surface-sunken/70 rounded w-1/3"></div>
        </div>
      </div>

      <!-- Contenido por Subpestaña -->
      <template v-else>
        <!-- TAB 1: COMPRAS -->
        <section v-if="activeTab === 'compras'" class="space-y-4">
          <!-- FiltersToolbar -->
          <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
              <input
                v-model="searchQuery"
                type="text"
                placeholder="Buscar comercio, # orden o pack..."
                class="w-full sm:w-[300px] h-9 px-4 rounded-full bg-surface border border-border-subtle text-xs text-content-strong placeholder:text-content-muted focus:outline-none focus:border-brand transition-colors"
              />

              <div class="flex flex-wrap items-center gap-2">
                <button
                  v-for="chip in purchaseStatusChips"
                  :key="chip.key"
                  type="button"
                  class="h-[34px] px-4 rounded-full text-[13px] transition-colors cursor-pointer"
                  :class="
                    purchaseStatusFilter === chip.key
                      ? 'bg-content-strong text-surface font-bold'
                      : 'bg-surface border border-border-subtle text-content-strong font-medium hover:border-brand/40'
                  "
                  @click="purchaseStatusFilter = chip.key"
                >
                  {{ chip.label }}
                </button>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <select
                v-model="periodFilter"
                aria-label="Filtrar por período"
                class="h-[34px] px-3 rounded-[9px] bg-surface border border-border-subtle text-xs font-medium text-content-strong focus:outline-none focus:border-brand cursor-pointer"
              >
                <option v-for="opt in periodOptions" :key="opt.value" :value="opt.value">
                  {{ opt.label }}
                </option>
              </select>

              <select
                v-model="sortBy"
                aria-label="Ordenar compras"
                class="h-[34px] px-3 rounded-[9px] bg-surface border border-border-subtle text-xs font-medium text-content-strong focus:outline-none focus:border-brand cursor-pointer"
              >
                <option v-for="opt in sortOptions" :key="opt.value" :value="opt.value">
                  {{ opt.label }}
                </option>
              </select>
            </div>
          </div>

          <!-- Empty State -->
          <div
            v-if="filteredPurchases.length === 0"
            class="bg-surface border border-border-subtle rounded-[16px] p-10 text-center space-y-3"
          >
            <h3 class="text-lg font-bold text-content-strong font-heading">
              {{ purchases.length === 0 ? 'Todavía no tenés historial de compras' : 'No encontramos compras con esos filtros' }}
            </h3>
            <p class="text-xs sm:text-sm text-content-secondary max-w-md mx-auto">
              {{
                purchases.length === 0
                  ? 'Cuando retires packs sorpresa o registres cancelaciones/reclamos, vas a poder consultarlos acá.'
                  : 'Probá limpiando la búsqueda o cambiando los filtros de estado y período.'
              }}
            </p>
            <div class="pt-1">
              <RouterLink
                v-if="purchases.length === 0"
                to="/customer/offers"
                class="inline-flex items-center gap-1.5 h-9 px-4 rounded-[10px] bg-brand hover:bg-brand-hover text-surface text-xs font-bold transition-colors"
              >
                Explorar packs sorpresa →
              </RouterLink>
              <button
                v-else
                type="button"
                class="h-9 px-4 rounded-[10px] border border-border-subtle bg-surface hover:border-brand text-xs font-bold text-content-strong cursor-pointer"
                @click="searchQuery = ''; purchaseStatusFilter = 'todas'; periodFilter = 'all';"
              >
                Limpiar filtros
              </button>
            </div>
          </div>

          <!-- PurchaseHistoryList -->
          <div v-else class="space-y-2.5">
            <HistoryPurchaseCard
              v-for="purchase in filteredPurchases"
              :key="purchase.sell_id"
              :purchase="purchase"
              :highlighted="Number(highlightedSellId) === Number(purchase.sell_id)"
              @open-receipt="openReceiptForPurchase"
              @open-rating="openRatingForPurchase"
              @open-claim="openClaimForPurchase"
              @view-claim="jumpToClaim"
              @view-refund="jumpToRefund"
            />
          </div>
        </section>

        <!-- TAB 2: RECLAMOS -->
        <HistoryClaimsTab
          v-else-if="activeTab === 'reclamos'"
          :claims="filteredClaims"
          :counts="claimCounts"
          :status-filter="claimStatusFilter"
          :selected-claim-id="selectedClaimId"
          :selected-claim="selectedClaim"
          :load-evidence-url="fetchClaimEvidenceUrl"
          @update:status-filter="claimStatusFilter = $event"
          @select-claim="selectedClaimId = $event"
          @view-purchase="jumpToPurchase"
          @open-start-claim="showStartClaimSelector = true"
        />

        <!-- TAB 3: REEMBOLSOS -->
        <HistoryRefundsTab
          v-else-if="activeTab === 'reembolsos'"
          :refunds="filteredRefunds"
          :total-refunded="totalRefundedFiltered"
          :highlighted-sell-id="highlightedSellId"
          :highlighted-claim-id="highlightedClaimId"
          @view-claim="jumpToClaim"
          @open-receipt="openReceiptBySellId"
        />

        <!-- TAB 4: REPORTES DE GASTO -->
        <HistoryReportsTab
          v-else-if="activeTab === 'reportes'"
          :analytics="spendingAnalytics"
          :granularity="reportGranularity"
          :year="reportYear"
        />
      </template>
    </div>

    <!-- Modales compartidos -->
    <HistoryReceiptModal
      v-model="showReceiptModal"
      :purchase="selectedReceiptPurchase"
      @open-claim="openClaimForPurchase"
      @view-claim="jumpToClaim"
    />

    <QuickRatingModal
      v-model="showRatingModal"
      :sell-id="selectedRatingPurchase?.sell_id || 0"
      :establishment-name="selectedRatingPurchase?.establishment?.name"
      :initial-rating="initialRatingValue"
      @reviewed="handleRatingSubmitted"
    />

    <PurchaseClaimModal
      v-model="showClaimModal"
      :sell-id="selectedClaimPurchase?.sell_id || 0"
      :establishment-name="selectedClaimPurchase?.establishment?.name || 'el comercio'"
      @submitted="handleClaimSubmitted"
    />

    <StartClaimSelectorModal
      v-model="showStartClaimSelector"
      :eligible-purchases="claimablePurchases"
      @select-purchase="openClaimForPurchase"
    />
  </div>
</template>

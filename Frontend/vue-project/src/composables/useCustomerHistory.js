import { computed, ref, shallowRef } from 'vue';
import axiosInstance from '@/lib/axios';
import {
  buildHistoryCsv,
  buildRefundRecords,
  buildSpendingAnalytics,
  getAvailableYears,
  matchesPeriodDays,
  mergeCustomerPurchases,
} from '@/utils/customerHistoryHelpers';

const DEFAULT_CLAIM_WINDOW_DAYS = 14;

export function useCustomerHistory() {
  const purchases = ref([]);
  const claims = ref([]);
  const loading = shallowRef(true);
  const error = shallowRef(null);

  // Estado de navegación y filtros
  const activeTab = shallowRef('compras'); // 'compras' | 'reclamos' | 'reembolsos' | 'reportes'
  const searchQuery = shallowRef('');
  const purchaseStatusFilter = shallowRef('todas'); // 'todas' | 'retiradas' | 'reembolsadas' | 'con_reclamo'
  const periodFilter = shallowRef('all'); // 'all' | '30' | '90' | '365'
  const sortBy = shallowRef('recent'); // 'recent' | 'price_desc' | 'price_asc'

  const claimStatusFilter = shallowRef('todos'); // 'todos' | 'en_revision' | 'resueltos'
  const selectedClaimId = shallowRef(null);

  const refundYearFilter = shallowRef(new Date().getFullYear());
  const reportGranularity = shallowRef('semanas'); // 'semanas' | 'meses' | 'anio'
  const reportYear = shallowRef(new Date().getFullYear());

  const fetchHistory = async (silent = false) => {
    try {
      if (!silent) loading.value = true;
      error.value = null;

      const [historyRes, reservationsRes, claimsRes] = await Promise.all([
        axiosInstance.get('/customer/pack-reservations/history'),
        axiosInstance.get('/customer/pack-reservations'),
        axiosInstance.get('/customer/claims'),
      ]);

      const historyData = historyRes.data?.data ?? historyRes.data ?? [];
      const reservationsData = reservationsRes.data?.data ?? reservationsRes.data ?? [];
      const claimsData = claimsRes.data?.data ?? claimsRes.data ?? [];

      claims.value = Array.isArray(claimsData) ? claimsData : [];
      purchases.value = mergeCustomerPurchases(
        Array.isArray(historyData) ? historyData : [],
        Array.isArray(reservationsData) ? reservationsData : [],
        claims.value
      );

      // Si el usuario tiene años previos y el año seleccionado por defecto no tiene datos, conservar años reales disponibles
      const years = getAvailableYears(purchases.value, refunds.value);
      if (years.length > 0 && !years.includes(Number(reportYear.value))) {
        reportYear.value = years[0];
      }
      if (years.length > 0 && !years.includes(Number(refundYearFilter.value))) {
        refundYearFilter.value = years[0];
      }

      if (claims.value.length > 0 && !claims.value.some((c) => Number(c.id) === Number(selectedClaimId.value))) {
        selectedClaimId.value = claims.value[0].id;
      }
    } catch (err) {
      console.error('Error al cargar historial del comprador:', err);
      error.value = 'No pudimos sincronizar tu historial con el servidor.';
    } finally {
      if (!silent) loading.value = false;
    }
  };

  // Contadores para pestañas y chips de Compras
  const purchaseCounts = computed(() => {
    const list = purchases.value;
    return {
      todas: list.length,
      retiradas: list.filter((p) => p.state === 'picked_up' || p.is_picked_up).length,
      reembolsadas: list.filter((p) => p.is_refunded || p.state === 'cancelled').length,
      con_reclamo: list.filter((p) => Boolean(p.claim)).length,
    };
  });

  const filteredPurchases = computed(() => {
    let list = [...purchases.value];

    if (purchaseStatusFilter.value === 'retiradas') {
      list = list.filter((p) => p.state === 'picked_up' || p.is_picked_up);
    } else if (purchaseStatusFilter.value === 'reembolsadas') {
      list = list.filter((p) => p.is_refunded || p.state === 'cancelled');
    } else if (purchaseStatusFilter.value === 'con_reclamo') {
      list = list.filter((p) => Boolean(p.claim));
    }

    if (periodFilter.value !== 'all') {
      list = list.filter((p) => matchesPeriodDays(p.event_date || p.created_at, periodFilter.value));
    }

    if (searchQuery.value.trim()) {
      const q = searchQuery.value.toLowerCase().trim();
      list = list.filter((p) => {
        const estName = (p.establishment?.name || '').toLowerCase();
        const estAddr = (p.establishment?.address || '').toLowerCase();
        const idStr = String(p.sell_id);
        const packMatch = (p.offers || []).some((o) =>
          (o.pack_name || '').toLowerCase().includes(q)
        );
        return estName.includes(q) || estAddr.includes(q) || idStr.includes(q) || packMatch;
      });
    }

    if (sortBy.value === 'price_desc') {
      list.sort((a, b) => Number(b.paid_amount || 0) - Number(a.paid_amount || 0));
    } else if (sortBy.value === 'price_asc') {
      list.sort((a, b) => Number(a.paid_amount || 0) - Number(b.paid_amount || 0));
    } else {
      list.sort((a, b) => new Date(b.created_at || 0).getTime() - new Date(a.created_at || 0).getTime());
    }

    return list;
  });

  const purchasesHeaderStats = computed(() => {
    const valid = filteredPurchases.value.filter(
      (p) => p.state !== 'cancelled' && p.payment_status !== 'refunded'
    );
    return {
      count: filteredPurchases.value.length,
      totalSpent: valid.reduce((sum, p) => sum + Number(p.effective_spent || 0), 0),
      totalSaved: valid.reduce((sum, p) => sum + Number(p.saved_amount || 0), 0),
    };
  });

  // Compras elegibles para "+ Iniciar reclamo"
  const claimablePurchases = computed(() => purchases.value.filter((p) => Boolean(p.can_claim)));

  // Contadores y lista de Reclamos
  const claimCounts = computed(() => ({
    todos: claims.value.length,
    en_revision: claims.value.filter((c) => c.status === 'pending' || c.status === 'under_review').length,
    resueltos: claims.value.filter((c) => c.status === 'approved' || c.status === 'rejected').length,
  }));

  const filteredClaims = computed(() => {
    if (claimStatusFilter.value === 'en_revision') {
      return claims.value.filter((c) => c.status === 'pending' || c.status === 'under_review');
    }
    if (claimStatusFilter.value === 'resueltos') {
      return claims.value.filter((c) => c.status === 'approved' || c.status === 'rejected');
    }
    return claims.value;
  });

  const selectedClaim = computed(() => {
    const match = filteredClaims.value.find((c) => Number(c.id) === Number(selectedClaimId.value));
    return match || filteredClaims.value[0] || null;
  });

  // Reembolsos reales
  const refunds = computed(() => buildRefundRecords(purchases.value, claims.value));

  const availableYears = computed(() => getAvailableYears(purchases.value, refunds.value));

  const filteredRefunds = computed(() => {
    if (!refundYearFilter.value || refundYearFilter.value === 'all') {
      return refunds.value;
    }
    const targetYear = Number(refundYearFilter.value);
    return refunds.value.filter((r) => {
      const d = new Date(r.date || '');
      return !Number.isNaN(d.getTime()) && d.getFullYear() === targetYear;
    });
  });

  const totalRefundedFiltered = computed(() =>
    filteredRefunds.value.reduce((sum, r) => sum + Number(r.amount || 0), 0)
  );

  // Analíticas reales para Reportes de gasto
  const spendingAnalytics = computed(() =>
    buildSpendingAnalytics(purchases.value, {
      year: reportYear.value,
      granularity: reportGranularity.value,
    })
  );

  const exportReportCsv = () => {
    const csv = buildHistoryCsv(purchases.value);
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `tatelestai-historial-${reportYear.value}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  };

  const fetchClaimEvidenceUrl = async (evidenceUrl) => {
    const res = await axiosInstance.get(evidenceUrl, { responseType: 'blob' });
    return URL.createObjectURL(res.data);
  };

  return {
    claimWindowDays: DEFAULT_CLAIM_WINDOW_DAYS,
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
  };
}

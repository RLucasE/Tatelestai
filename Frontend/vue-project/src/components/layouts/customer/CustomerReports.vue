<script setup>
import { onMounted, ref } from "vue";
import { RouterLink } from "vue-router";
import axiosInstance from "@/lib/axios";

const reports = ref([]);
const loading = ref(true);
const error = ref(null);

const statusLabels = {
  pending: "Pendiente",
  reviewing: "En revisión",
  resolved: "Resuelto",
  dismissed: "Desestimado",
};

const reasonLabels = {
  inappropriate: "Contenido inapropiado",
  fraud: "Fraude o estafa",
  false_information: "Información falsa",
  spam: "Spam",
  expired_product: "Producto vencido",
  poor_quality: "Mala calidad",
  other: "Otro motivo",
};

const typeLabels = {
  offer: "Oferta / Pack",
  establishment: "Establecimiento",
  user: "Usuario",
};

const badgeClass = (status) => {
  if (status === "resolved") return "bg-success/15 text-success border-success/30";
  if (status === "dismissed") return "bg-surface-sunken text-content-muted border-border-subtle";
  return "bg-warning/15 text-brand border-warning/30";
};

const formatDate = (value) => {
  if (!value) return "—";
  try {
    return new Date(value).toLocaleDateString("es-AR", {
      day: "2-digit",
      month: "short",
      year: "numeric",
    });
  } catch {
    return value;
  }
};

const fetchMyReports = async () => {
  try {
    loading.value = true;
    error.value = null;
    const { data } = await axiosInstance.get("/my-reports");
    reports.value = Array.isArray(data?.data) ? data.data : [];
  } catch (err) {
    console.error("Error cargando reportes:", err);
    error.value = "No pudimos cargar tus reportes enviados.";
  } finally {
    loading.value = false;
  }
};

onMounted(fetchMyReports);
</script>

<template>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 space-y-6 text-content">
    <header class="flex items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-extrabold text-content-strong tracking-tight font-heading">
          Mis Reportes
        </h1>
        <p class="text-xs sm:text-sm text-content-secondary mt-1">
          Seguimiento de los reportes que enviaste a moderación
        </p>
      </div>
      <RouterLink
        to="/customer/profile"
        class="h-9 px-4 inline-flex items-center rounded-[10px] border border-border-subtle bg-surface hover:bg-surface-sunken text-xs font-bold text-content transition-colors"
      >
        ← Volver al perfil
      </RouterLink>
    </header>

    <div v-if="loading" class="bg-surface border border-border-subtle rounded-[22px] p-10 text-center text-sm text-content-secondary">
      Cargando tus reportes...
    </div>

    <div v-else-if="error" class="bg-surface border border-danger/30 rounded-[22px] p-8 text-center space-y-3">
      <p class="text-sm font-semibold text-danger">{{ error }}</p>
      <button
        type="button"
        class="h-9 px-4 rounded-[10px] bg-brand text-surface text-xs font-bold cursor-pointer"
        @click="fetchMyReports"
      >
        Reintentar
      </button>
    </div>

    <div v-else-if="reports.length === 0" class="bg-surface border border-border-subtle rounded-[22px] p-10 text-center space-y-2">
      <h2 class="text-base font-bold text-content-strong">Todavía no enviaste reportes</h2>
      <p class="text-xs sm:text-sm text-content-secondary">
        Si detectás algún inconveniente con un comercio o pack, podés reportarlo desde su detalle.
      </p>
    </div>

    <div v-else class="space-y-4">
      <article
        v-for="report in reports"
        :key="report.id"
        class="bg-surface border border-border-subtle rounded-[18px] p-5 space-y-3 shadow-xs"
      >
        <div class="flex flex-wrap items-start justify-between gap-3">
          <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-2.5 py-0.5 rounded-full bg-surface-sunken border border-border-subtle text-[11px] font-semibold text-content-secondary">
                {{ typeLabels[report.reportable_type] || report.reportable_type }}
              </span>
              <span class="text-xs font-semibold text-content-muted">
                • {{ reasonLabels[report.reason] || report.reason }}
              </span>
            </div>
            <h2 class="text-base font-bold text-content-strong">
              {{ report.report_name || `#${report.reportable_id}` }}
            </h2>
          </div>

          <span
            class="px-3 py-1 rounded-full text-xs font-bold border"
            :class="badgeClass(report.status)"
          >
            {{ statusLabels[report.status] || report.status }}
          </span>
        </div>

        <p class="text-xs sm:text-sm text-content-secondary leading-relaxed">
          {{ report.description }}
        </p>

        <div
          v-if="report.admin_notes"
          class="p-3 rounded-xl bg-surface-sunken border border-border-subtle text-xs text-content-secondary"
        >
          <span class="font-bold text-content-strong">Respuesta de moderación:</span>
          {{ report.admin_notes }}
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[11px] text-content-muted">
          <span>Enviado el {{ formatDate(report.created_at) }}</span>
          <span v-if="report.reviewed_at">Revisado el {{ formatDate(report.reviewed_at) }}</span>
        </div>
      </article>
    </div>
  </div>
</template>

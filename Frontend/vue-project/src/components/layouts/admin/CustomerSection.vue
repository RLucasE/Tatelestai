<script setup>
import { useRouter } from 'vue-router';

const router = useRouter();

const props = defineProps({
  user: {
    type: Object,
    required: true
  }
});

const formatDate = (dateStr) => {
  if (!dateStr) return 'No disponible';
  return new Date(dateStr).toLocaleDateString('es-AR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  });
};

const formatMoney = (value) => {
  return Number(value ?? 0).toLocaleString('es-AR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
};

const stateLabel = (state) => {
  const labels = {
    active: 'Activo',
    inactive: 'Inactivo',
    waiting_for_confirmation: 'En revisión',
    denied_confirmation: 'Rechazado',
    registering: 'Registrando',
    selecting: 'Eligiendo rol',
  };
  return labels[state] || state || 'Desconocido';
};

const verCompras = () => {
  router.push({ name: 'adm-customer-purchases', params: { id: props.user.id } });
};
</script>

<template>
  <section class="customer-section">
    <h2 class="section-title">Información de Cliente</h2>
    <div class="customer-info">
      <div class="info-grid">
        <div class="info-item">
          <span class="label">Estado del cliente</span>
          <span class="value">{{ stateLabel(user.state) }}</span>
        </div>
        <div class="info-item">
          <span class="label">Fecha de registro</span>
          <span class="value">{{ formatDate(user.created_at) }}</span>
        </div>
        <div class="info-item">
          <span class="label">Compras realizadas</span>
          <span class="value">{{ user.purchases_count ?? 0 }}</span>
        </div>
        <div class="info-item">
          <span class="label">Total gastado</span>
          <span class="value">${{ formatMoney(user.total_spent) }}</span>
        </div>
      </div>

      <div class="customer-actions">
        <h3 class="sub-title">Acciones disponibles</h3>
        <div class="actions-grid">
          <button class="action-btn" @click="verCompras">Ver historial de compras</button>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.customer-section {
  margin-top: 20px;
}

.section-title {
  margin: 0 0 16px 0;
  font-size: 1.2rem;
  color: var(--color-text);
}

.customer-info {
  background: var(--color-primary);
  border: 1px solid var(--color-border);
  box-shadow: var(--shadow-card);
  border-radius: 12px;
  padding: 16px;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  margin-bottom: 20px;
}

.info-item {
  display: flex;
  flex-direction: column;
}

.label {
  color: var(--color-text-secondary);
  font-size: 0.85rem;
  margin-bottom: 4px;
}

.value {
  font-weight: 700;
  color: var(--color-text);
}

.sub-title {
  margin: 0 0 12px 0;
  font-size: 1rem;
  color: var(--color-heading);
}

.actions-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.action-btn {
  background: var(--color-secondary);
  border: 1px solid var(--color-border);
  border-radius: 8px;
  color: var(--color-text);
  padding: 8px 12px;
  cursor: pointer;
  font-size: 0.9rem;
  font-weight: 500;
  transition: all 0.2s;
}

.action-btn:hover {
  background: var(--color-surface-sunken-base, #F2ECE4);
  border-color: var(--color-accent);
  color: var(--color-accent);
}

@media (max-width: 640px) {
  .info-grid {
    grid-template-columns: 1fr;
  }

  .actions-grid {
    flex-direction: column;
  }
}
</style>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useNotificationStore } from '@/stores/notifications';
import { presentNotification } from '@/utils/notificationPresentation';

const router = useRouter();
const notificationStore = useNotificationStore();
const isOpen = ref(false);
const dropdownRef = ref(null);

const toggleDropdown = () => {
  isOpen.value = !isOpen.value;
  if (isOpen.value && notificationStore.notifications.length === 0) {
    notificationStore.fetchNotifications();
  }
};

const closeDropdown = (e) => {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    isOpen.value = false;
  }
};

const handleKeyDown = (e) => {
  if (e.key === 'Escape' && isOpen.value) {
    isOpen.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', closeDropdown);
  document.addEventListener('keydown', handleKeyDown);
});

onUnmounted(() => {
  document.removeEventListener('click', closeDropdown);
  document.removeEventListener('keydown', handleKeyDown);
});

const formatTime = (isoString) => {
  if (!isoString) return '';
  const date = new Date(isoString);
  const now = new Date();
  const diffMinutes = Math.floor((now - date) / (1000 * 60));

  if (diffMinutes < 1) return 'Recién';
  if (diffMinutes < 60) return `Hace ${diffMinutes}m`;
  const diffHours = Math.floor(diffMinutes / 60);
  if (diffHours < 24) return `Hace ${diffHours}h`;
  return date.toLocaleDateString('es-AR', { day: '2-digit', month: '2-digit' });
};

const highlightPillClass = (tone) => {
  switch (tone) {
    case 'success':
      return 'bg-success/12 text-success border-success/25';
    case 'danger':
      return 'bg-danger/12 text-danger border-danger/25';
    case 'warning':
      return 'bg-warning/15 text-warning border-warning/30';
    default:
      return 'bg-surface-sunken text-content-strong border-border-subtle';
  }
};

const handleNotificationClick = async (item) => {
  const { target } = presentNotification(item);

  if (!item.is_read) {
    notificationStore.markAsRead(item.id);
  }

  isOpen.value = false;

  if (target) {
    notificationStore.requestFocus(target, item);
    await router.push(target);
  }
};
</script>

<template>
  <div ref="dropdownRef" class="relative">
    <!-- Botón de Campanita -->
    <button
      type="button"
      class="relative flex items-center justify-center w-9 h-9 rounded-full transition-all select-none border border-transparent text-content hover:bg-canvas hover:border-border-subtle active:scale-95 cursor-pointer"
      :class="{ 'bg-canvas border-border-subtle': isOpen }"
      aria-label="Notificaciones"
      :aria-expanded="String(isOpen)"
      @click="toggleDropdown"
    >
      <svg class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="1.8"
          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
        />
      </svg>

      <!-- Badge de no leídas -->
      <span
        v-if="notificationStore.unreadCount > 0"
        class="absolute -top-0.5 -right-0.5 flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-surface bg-brand rounded-full border-2 border-surface tabular-nums"
      >
        {{ notificationStore.unreadCount > 99 ? '99+' : notificationStore.unreadCount }}
      </span>
    </button>

    <!-- Dropdown Flotante -->
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="transform scale-95 opacity-0 translate-y-1"
      enter-to-class="transform scale-100 opacity-100 translate-y-0"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="transform scale-100 opacity-100 translate-y-0"
      leave-to-class="transform scale-95 opacity-0 translate-y-1"
    >
      <div
        v-if="isOpen"
        class="absolute right-0 mt-2 w-80 sm:w-96 rounded-[20px] bg-surface border border-border-subtle shadow-card py-3 z-50 overflow-hidden text-content"
      >
        <!-- Encabezado del Dropdown -->
        <div class="flex items-center justify-between px-4 pb-2.5 border-b border-border-subtle">
          <div class="flex items-center gap-2">
            <span class="type-overline text-content">Notificaciones</span>
            <span
              v-if="notificationStore.unreadCount > 0"
              class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand/14 text-brand border border-brand/30 tabular-nums"
            >
              {{ notificationStore.unreadCount }} nuevas
            </span>
          </div>

          <button
            v-if="notificationStore.unreadCount > 0"
            type="button"
            class="text-xs font-bold text-brand hover:text-brand-hover transition-colors cursor-pointer"
            @click="notificationStore.markAllAsRead"
          >
            Marcar todas leídas
          </button>
        </div>

        <!-- Lista de Notificaciones -->
        <div class="max-h-96 overflow-y-auto divide-y divide-border-subtle/60 custom-scrollbar">
          <div
            v-if="notificationStore.loading && notificationStore.notifications.length === 0"
            class="p-6 text-center text-xs text-content-secondary"
          >
            Cargando notificaciones...
          </div>

          <div
            v-else-if="notificationStore.error && notificationStore.notifications.length === 0"
            class="p-6 text-center space-y-2"
          >
            <p class="text-xs text-danger">{{ notificationStore.error }}</p>
            <button
              type="button"
              class="text-xs font-bold text-brand hover:underline cursor-pointer"
              @click="notificationStore.fetchNotifications"
            >
              Reintentar
            </button>
          </div>

          <div
            v-else-if="notificationStore.notifications.length === 0"
            class="p-6 text-center text-xs text-content-secondary"
          >
            <p>No tienes notificaciones por el momento.</p>
          </div>

          <template v-else>
            <button
              v-for="item in notificationStore.notifications"
              :key="item.id"
              type="button"
              class="w-full text-left p-3.5 hover:bg-canvas transition-colors flex items-start gap-3 cursor-pointer"
              :class="{ 'bg-surface-elevated': !item.is_read }"
              @click="handleNotificationClick(item)"
            >
              <!-- Ícono semántico según event_type -->
              <div
                class="w-8 h-8 rounded-xl border flex items-center justify-center shrink-0 mt-0.5"
                :class="presentNotification(item).iconClass"
              >
                <svg
                  v-if="presentNotification(item).iconKind === 'check'"
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <svg
                  v-else-if="presentNotification(item).iconKind === 'close'"
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <svg
                  v-else-if="presentNotification(item).iconKind === 'cart'"
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <svg
                  v-else-if="presentNotification(item).iconKind === 'warning'"
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <svg
                  v-else
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>

              <!-- Contenido -->
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                  <h4 class="text-xs font-bold text-content-strong truncate">{{ item.title }}</h4>
                  <span class="text-[10px] text-content-secondary shrink-0">{{ formatTime(item.created_at) }}</span>
                </div>

                <p class="text-xs text-content-secondary mt-0.5 line-clamp-3 leading-relaxed break-words">
                  {{ item.message }}
                </p>

                <!-- Chips de contexto -->
                <div
                  v-if="presentNotification(item).highlights.length > 0"
                  class="flex flex-wrap items-center gap-1 mt-1.5"
                >
                  <span
                    v-for="(chip, idx) in presentNotification(item).highlights"
                    :key="idx"
                    class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[10px] font-semibold border"
                    :class="highlightPillClass(chip.tone)"
                  >
                    {{ chip.label }}
                  </span>
                </div>

                <span
                  v-if="presentNotification(item).target"
                  class="inline-block mt-1.5 text-[11px] font-bold text-brand"
                >
                  {{ presentNotification(item).actionLabel }} →
                </span>
              </div>

              <!-- Punto de no leída -->
              <div v-if="!item.is_read" class="w-2 h-2 rounded-full bg-brand shrink-0 mt-2"></div>
            </button>
          </template>
        </div>
      </div>
    </Transition>
  </div>
</template>

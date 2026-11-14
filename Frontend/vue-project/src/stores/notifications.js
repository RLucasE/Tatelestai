import { defineStore } from 'pinia';
import { ref } from 'vue';
import axiosInstance from '@/lib/axios';
import { getEchoInstance, disconnectEcho } from '@/lib/echo';
import { getNotificationVisual, presentNotification } from '@/utils/notificationPresentation';

export const useNotificationStore = defineStore('notifications', () => {
  const notifications = ref([]);
  const unreadCount = ref(0);
  const loading = ref(false);
  const error = ref(null);

  // Sistema de Toasts flotantes
  const toasts = ref([]);

  // Banderas / Eventos reactivos para sincronizar vistas activas sin recargar página
  const lastOrderEvent = ref(null);
  const focusRequest = ref(null);

  let currentUserId = null;

  function requestFocus(target, item = null) {
    if (!target) return;
    const query = typeof target === 'object' ? target.query || {} : {};
    const path = typeof target === 'string' ? target.split('?')[0] : target.path || null;
    focusRequest.value = {
      path,
      tab: query.tab || null,
      sell_id: query.sell_id ?? item?.sell_id ?? item?.sellId ?? item?.meta?.sell_id ?? null,
      claim_id: query.claim_id ?? item?.claim_id ?? item?.claimId ?? item?.meta?.claim_id ?? null,
      offer_id: query.offer_id ?? item?.offer_id ?? item?.offerId ?? item?.meta?.offer_id ?? null,
      timestamp: Date.now(),
    };
  }

  function pushToast({
    title,
    message,
    type = 'info',
    actionUrl = null,
    target = null,
    actionLabel = null,
    eventType = 'info',
    highlights = [],
    notificationId = null,
    sellId = null,
    offerId = null,
    meta = {},
    timeout = 6000,
  }) {
    const id = Date.now() + Math.random().toString(36).substring(2, 7);
    const toast = {
      id,
      title,
      message,
      type,
      actionUrl,
      target: target ?? actionUrl,
      actionLabel,
      eventType,
      highlights,
      notificationId,
      sellId,
      offerId,
      meta,
    };
    toasts.value.push(toast);

    if (timeout > 0) {
      setTimeout(() => {
        removeToast(id);
      }, timeout);
    }
  }

  function removeToast(id) {
    toasts.value = toasts.value.filter((t) => t.id !== id);
  }

  async function fetchNotifications() {
    try {
      loading.value = true;
      error.value = null;
      const res = await axiosInstance.get('/notifications');
      notifications.value = res.data.data || [];
      unreadCount.value = res.data.unread_count || 0;
    } catch (err) {
      console.error('[NotificationStore] Error cargando notificaciones:', err);
      error.value = 'No se pudieron cargar las notificaciones.';
    } finally {
      loading.value = false;
    }
  }

  async function markAsRead(id) {
    if (!id) return;
    const target = notifications.value.find((n) => n.id === id);
    if (target?.is_read) return;

    try {
      const res = await axiosInstance.patch(`/notifications/${id}/read`);
      unreadCount.value = res.data.unread_count ?? Math.max(0, unreadCount.value - 1);
      if (target) {
        target.is_read = true;
        target.read_at = new Date().toISOString();
      }
    } catch (err) {
      console.error('[NotificationStore] Error marcando como leída:', err);
    }
  }

  async function markAllAsRead() {
    try {
      await axiosInstance.post('/notifications/read-all');
      unreadCount.value = 0;
      notifications.value.forEach((n) => {
        n.is_read = true;
        n.read_at = new Date().toISOString();
      });
    } catch (err) {
      console.error('[NotificationStore] Error marcando todas como leídas:', err);
    }
  }

  function connectRealtime(userId) {
    if (!userId) return;
    if (currentUserId === userId) return; // Ya conectado a este usuario

    currentUserId = userId;
    const echo = getEchoInstance();

    // 1. Canal privado del usuario autenticado (notificaciones de órdenes, cancelaciones, retiros, reclamos)
    echo
      .private(`App.Models.User.${userId}`)
      .notification((notification) => {
        const formatted = {
          id: notification.id,
          event_type: notification.event_type || 'info',
          title: notification.title || 'Nueva notificación',
          message: notification.message || '',
          sell_id: notification.sell_id ?? null,
          offer_id: notification.offer_id ?? null,
          establishment_id: notification.establishment_id ?? null,
          action_url: notification.action_url ?? null,
          meta: notification.meta || {},
          is_read: false,
          created_at: notification.created_at || new Date().toISOString(),
        };

        // Evitar duplicados ante reconexiones
        if (formatted.id && notifications.value.some((n) => n.id === formatted.id)) {
          return;
        }

        // Agregar al inicio del feed
        notifications.value.unshift(formatted);
        unreadCount.value += 1;

        const presented = presentNotification(formatted);
        const { toastType } = getNotificationVisual(formatted.event_type);

        pushToast({
          title: formatted.title,
          message: formatted.message,
          type: toastType,
          actionUrl: formatted.action_url,
          target: presented.target,
          actionLabel: presented.actionLabel,
          eventType: formatted.event_type,
          highlights: presented.highlights,
          notificationId: formatted.id,
          sellId: formatted.sell_id,
          offerId: formatted.offer_id,
          meta: formatted.meta,
        });

        // Emitir reactividad para vistas que observan eventos de orden, carrito o reclamos
        lastOrderEvent.value = {
          event_type: formatted.event_type,
          sell_id: formatted.sell_id,
          offer_id: formatted.offer_id,
          meta: formatted.meta,
          timestamp: Date.now(),
        };
      });
  }

  function disconnect() {
    if (currentUserId) {
      try {
        // Cerrar directamente el cliente Echo sin `leave()` previo evita que pusher-js
        // programe `socket.send(unsubscribe)` vía `util.defer` sobre un WebSocket ya cerrado.
        disconnectEcho();
      } catch (err) {
        console.warn('[Notifications] Error al desconectar Echo:', err);
      } finally {
        currentUserId = null;
      }
    }
  }

  return {
    notifications,
    unreadCount,
    loading,
    error,
    toasts,
    lastOrderEvent,
    focusRequest,
    requestFocus,
    fetchNotifications,
    markAsRead,
    markAllAsRead,
    pushToast,
    removeToast,
    connectRealtime,
    disconnect,
  };
});

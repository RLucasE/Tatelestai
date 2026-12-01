import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import axiosInstance from '@/lib/axios';

export const useCartStore = defineStore(
  'cart',
  () => {
    const rawCart = ref([]);
    const loading = ref(false);
    const error = ref(null);

    // Items aplanados de todos los comercios en el carrito
    const items = computed(() => {
      const flat = [];
      if (Array.isArray(rawCart.value)) {
        rawCart.value.forEach((group) => {
          if (Array.isArray(group)) {
            group.forEach((item) => flat.push(item));
          } else if (group && typeof group === 'object' && (group.offer_id != null || group.id != null)) {
            flat.push(group);
          }
        });
      }
      return flat;
    });

    const totalItemsCount = computed(() => {
      return items.value.reduce((acc, item) => acc + Number(item.quantity || 0), 0);
    });

    function getItemQuantity(offerId) {
      if (!offerId) return 0;
      const targetId = Number(offerId);
      const found = items.value.find((item) => Number(item.offer_id ?? item.id) === targetId);
      return found ? Number(found.quantity || 0) : 0;
    }

    function getQuantityForOffer(offerId) {
      return getItemQuantity(offerId);
    }

    async function fetchCart() {
      try {
        loading.value = true;
        error.value = null;
        const response = await axiosInstance.get('/customer-cart');
        rawCart.value = Array.isArray(response.data) ? response.data : [];
      } catch (err) {
        if (err.response?.status === 404) {
          rawCart.value = [];
        } else {
          error.value = err.message || 'Error al cargar el carrito';
        }
      } finally {
        loading.value = false;
      }
    }

    async function addToCart(offerId, quantity = 1) {
      const response = await axiosInstance.post('/add-to-cart', {
        offer_id: Number(offerId),
        quantity: Number(quantity),
      });
      await fetchCart();
      return response;
    }

    function clearCart() {
      rawCart.value = [];
    }

    return {
      rawCart,
      items,
      loading,
      error,
      totalItemsCount,
      getItemQuantity,
      getQuantityForOffer,
      fetchCart,
      addToCart,
      clearCart,
    };
  },
  {
    persist: {
      key: 'customer_cart',
      storage: sessionStorage,
    },
  }
);

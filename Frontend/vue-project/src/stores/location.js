import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useLocationStore = defineStore(
  'location',
  () => {
    const latitude = ref(null)
    const longitude = ref(null)
    const radiusKm = ref(3)
    const manuallyCleared = ref(false)

    const isActive = computed(() => latitude.value !== null && longitude.value !== null)

    function setLocation(lat, lng) {
      latitude.value = lat
      longitude.value = lng
      manuallyCleared.value = false
    }

    function setRadius(km) {
      radiusKm.value = Math.min(Math.max(km, 1), 3)
    }

    let pendingLocationPromise = null

    function clearLocation() {
      latitude.value = null
      longitude.value = null
      manuallyCleared.value = true
    }

    function ensureUserLocation() {
      if (isActive.value) return Promise.resolve(true)
      if (manuallyCleared.value || typeof navigator === 'undefined' || !navigator.geolocation) {
        return Promise.resolve(false)
      }
      if (pendingLocationPromise) return pendingLocationPromise

      pendingLocationPromise = new Promise((resolve) => {
        navigator.geolocation.getCurrentPosition(
          (position) => {
            pendingLocationPromise = null
            if (isActive.value || manuallyCleared.value) {
              resolve(isActive.value)
              return
            }
            const lat = Number(position.coords.latitude.toFixed(6))
            const lng = Number(position.coords.longitude.toFixed(6))
            setLocation(lat, lng)
            resolve(true)
          },
          () => {
            pendingLocationPromise = null
            resolve(false)
          },
          { enableHighAccuracy: false, timeout: 6000, maximumAge: 300000 }
        )
      })

      return pendingLocationPromise
    }

    return {
      latitude,
      longitude,
      radiusKm,
      manuallyCleared,
      isActive,
      setLocation,
      setRadius,
      clearLocation,
      ensureUserLocation,
    }
  },
  {
    persist: {
      key: 'location',
      storage: sessionStorage,
    },
  }
)

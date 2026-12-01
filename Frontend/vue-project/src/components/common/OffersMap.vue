<template>
  <div class="offers-map-wrapper">
    <div ref="mapContainer" class="map-container"></div>

    <!-- Indicador flotante dinámico de búsqueda en la zona -->
    <Transition name="fade-badge">
      <div v-if="isSearching" class="map-status-badge searching">
        <span class="spinner-dot"></span>
        Buscando ofertas en esta zona...
      </div>
      <div v-else-if="statusMessage" class="map-status-badge info">
        {{ statusMessage }}
      </div>
    </Transition>

    <div class="map-legend">
      <span v-if="userLat != null && userLng != null" class="legend-item">
        <span class="user-legend-dot"></span>
        Tu ubicación
        <span class="legend-separator">·</span>
      </span>
      <span class="legend-item">
        <span class="store-legend-dot"></span>
        Comercios con ofertas
      </span>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, onUnmounted, toRaw } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import axiosInstance from '@/lib/axios'
import { calculateDistance, formatDistance } from '@/lib/helpers/geo'
import { createDarkTileLayer } from '@/lib/helpers/mapTheme'

function createStoreIcon() {
  return L.divIcon({
    className: 'custom-store-pin',
    html: `
      <div class="store-pin-wrapper" style="filter: drop-shadow(0 4px 8px rgba(70, 51, 79, 0.4));">
        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="44" viewBox="0 0 34 44" fill="none">
          <path d="M17 1.5C8.43959 1.5 1.5 8.43959 1.5 17C1.5 26.8 17 42 17 42C17 42 32.5 26.8 32.5 17C32.5 8.43959 25.5604 1.5 17 1.5Z" fill="var(--color-content-strong)" stroke="var(--color-surface)" stroke-width="2.5"/>
          <circle cx="17" cy="16.5" r="6" fill="var(--color-rescue)"/>
        </svg>
      </div>
    `,
    iconSize: [34, 44],
    iconAnchor: [17, 42],
  })
}

function createUserIcon() {
  return L.divIcon({
    className: 'user-marker-icon',
    html: `
      <div class="user-marker-pulse"></div>
      <div class="user-marker-dot"></div>
    `,
    iconSize: [24, 24],
    iconAnchor: [12, 12],
  })
}

const props = defineProps({
  userLat: {
    type: Number,
    default: null,
  },
  userLng: {
    type: Number,
    default: null,
  },
  searchQuery: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['offer-selected'])

const mapContainer = ref(null)
let map = null
let userMarker = null
let offersLayerGroup = null
let offersById = {}

let moveDebounceTimer = null
let abortController = null
let statusTimer = null

const isSearching = ref(false)
const statusMessage = ref('')

const DEFAULT_CENTER = [-24.7885, -65.4105] // Salta Capital
const DEFAULT_ZOOM = 13

const POPUP_STYLES = `
  background-color: var(--color-surface);
  color: var(--color-content);
  font-family: inherit;
  padding: 4px 0;
  min-width: 220px;
`

const POPUP_TITLE_STYLES = `
  font-weight: 700;
  font-size: 0.95rem;
  margin: 0 0 2px 0;
  color: var(--color-content);
`

const POPUP_ADDRESS_STYLES = `
  font-size: 0.78rem;
  color: var(--color-content-secondary);
  margin: 0 0 8px 0;
`

const POPUP_OFFER_STYLES = `
  padding: 6px 0;
  border-top: 1px solid var(--color-border-subtle);
`

const POPUP_OFFER_TITLE_STYLES = `
  font-size: 0.82rem;
  font-weight: 600;
  margin: 0 0 2px 0;
  color: var(--color-content);
`

const POPUP_META_STYLES = `
  font-size: 0.75rem;
  color: var(--color-content-secondary);
  margin: 0 0 4px 0;
`

const POPUP_BTN_STYLES = `
  display: inline-block;
  background-color: var(--color-brand);
  color: var(--color-surface);
  border: none;
  padding: 6px 14px;
  border-radius: 10px;
  font-size: 0.75rem;
  cursor: pointer;
  margin-top: 4px;
  font-weight: 600;
  transition: background-color 0.2s;
`

function groupOffersByLocation(offers) {
  const groups = {}
  for (const offer of offers) {
    const lat = offer.establishment?.latitude ?? offer.establishment_latitude
    const lng = offer.establishment?.longitude ?? offer.establishment_longitude
    if (lat == null || lng == null) continue
    const key = `${lat},${lng}`
    if (!groups[key]) {
      groups[key] = {
        lat,
        lng,
        name: offer.establishment?.name || offer.establishment_name || 'Comercio',
        address: offer.establishment?.address || offer.establishment_address || '',
        offers: [],
      }
    }
    groups[key].offers.push(offer)
  }
  return Object.values(groups)
}

function buildPopupContent(group) {
  const hasUserLocation = props.userLat != null && props.userLng != null

  const offerItems = group.offers.map((offer) => {
    let distanceMeta = ''
    if (hasUserLocation) {
      const dist = calculateDistance(props.userLat, props.userLng, group.lat, group.lng)
      distanceMeta = ` · ${formatDistance(dist)}`
    }

    let priceText = 'Ver detalle'
    if (offer.price != null) {
      priceText = `$${Number(offer.price).toLocaleString('es-AR')}`
    } else if (offer.products && offer.products.length > 0 && offer.products[0].price != null) {
      priceText = `$${Number(offer.products[0].price).toLocaleString('es-AR')}`
    }

    return `
      <div style="${POPUP_OFFER_STYLES}">
        <p style="${POPUP_OFFER_TITLE_STYLES}">${escapeHtml(offer.title)}</p>
        <p style="${POPUP_META_STYLES}">${priceText}${distanceMeta}</p>
        <button style="${POPUP_BTN_STYLES}" data-offer-id="${offer.id}"
          onmouseover="this.style.backgroundColor='var(--color-brand-hover)'"
          onmouseout="this.style.backgroundColor='var(--color-brand)'">
          Ver detalle
        </button>
      </div>
    `
  }).join('')

  return `
    <div style="${POPUP_STYLES}">
      <p style="${POPUP_TITLE_STYLES}">${escapeHtml(group.name)}</p>
      <p style="${POPUP_ADDRESS_STYLES}">${escapeHtml(group.address)}</p>
      ${offerItems}
    </div>
  `
}

function escapeHtml(text) {
  if (!text) return ''
  const div = document.createElement('div')
  div.textContent = text
  return div.innerHTML
}

function renderMarkers(offers) {
  if (!map || !offersLayerGroup) return

  offersLayerGroup.clearLayers()
  offersById = {}

  const groups = groupOffersByLocation(offers)

  for (const group of groups) {
    for (const offer of group.offers) {
      offersById[offer.id] = offer
    }

    const marker = L.marker([group.lat, group.lng], { icon: createStoreIcon() })
    marker.bindPopup(buildPopupContent(group), {
      maxWidth: 280,
      minWidth: 220,
      className: 'dark-popup',
    })
    offersLayerGroup.addLayer(marker)
  }
}

// Consulta de ofertas dinámicas dentro del área visible (Viewport / Bounding Box)
async function fetchOffersInViewport() {
  if (!map) return

  // Cancelar petición previa en vuelo
  if (abortController) {
    abortController.abort()
  }
  abortController = new AbortController()

  const bounds = map.getBounds()
  const center = bounds.getCenter()
  const northEast = bounds.getNorthEast()

  // Calcular radio que cubre la esquina de la caja de visión
  const radiusKm = Math.max(0.5, Number((center.distanceTo(northEast) / 1000).toFixed(2)))

  isSearching.value = true

  try {
    const params = {
      lat: center.lat,
      lng: center.lng,
      radius: radiusKm,
      per_page: 40,
    }

    if (props.searchQuery && props.searchQuery.trim() !== '') {
      params.search = props.searchQuery.trim()
    }

    const response = await axiosInstance.get('/packs', {
      params,
      signal: abortController.signal,
    })

    const offers = response.data?.data || []
    renderMarkers(offers)

    const count = offers.length
    statusMessage.value = count > 0
      ? `${count} ${count === 1 ? 'oferta encontrada' : 'ofertas encontradas'}`
      : 'No hay ofertas en esta zona'

    clearTimeout(statusTimer)
    statusTimer = setTimeout(() => {
      statusMessage.value = ''
    }, 3000)
  } catch (err) {
    // Ignorar cancelaciones causadas por nuevos movimientos del usuario
    if (err.name !== 'CanceledError' && err.code !== 'ERR_CANCELED') {
      console.error('Error al cargar ofertas del mapa:', err)
      statusMessage.value = 'Error al actualizar mapa'
      clearTimeout(statusTimer)
      statusTimer = setTimeout(() => {
        statusMessage.value = ''
      }, 3000)
    }
  } finally {
    isSearching.value = false
  }
}

function onMapMoveEnd() {
  clearTimeout(moveDebounceTimer)
  moveDebounceTimer = setTimeout(() => {
    fetchOffersInViewport()
  }, 350)
}

function initMap() {
  if (!mapContainer.value) return

  const initialCenter = (props.userLat != null && props.userLng != null)
    ? [props.userLat, props.userLng]
    : DEFAULT_CENTER

  map = L.map(mapContainer.value, {
    center: initialCenter,
    zoom: DEFAULT_ZOOM,
  })

  createDarkTileLayer().addTo(map)

  // Capa para los marcadores de comercios
  offersLayerGroup = L.layerGroup().addTo(map)

  // Marcador del usuario si tiene ubicación activa
  updateUserMarker()

  // Escuchar cuando el usuario termina de mover/arrastrar/zoom en el mapa
  map.on('moveend', onMapMoveEnd)

  // Delegar clics en popups
  map.on('popupopen', (e) => {
    const container = e.popup.getElement()
    if (!container) return

    const buttons = container.querySelectorAll('button[data-offer-id]')
    buttons.forEach((btn) => {
      btn.addEventListener('click', (event) => {
        const offerId = event.currentTarget.getAttribute('data-offer-id')
        const offer = offersById[offerId] || offersById[Number(offerId)]
        if (offer) {
          emit('offer-selected', toRaw(offer))
        }
      })
    })
  })

  // Carga inicial en la vista actual
  setTimeout(() => {
    if (map) {
      map.invalidateSize()
      fetchOffersInViewport()
    }
  }, 150)
}

function updateUserMarker() {
  if (!map) return

  if (props.userLat != null && props.userLng != null) {
    if (userMarker) {
      userMarker.setLatLng([props.userLat, props.userLng])
    } else {
      userMarker = L.marker([props.userLat, props.userLng], {
        icon: createUserIcon(),
        zIndexOffset: 1000,
      }).addTo(map)
      userMarker.bindTooltip('Tu ubicación', {
        permanent: false,
        direction: 'top',
        offset: [0, -10],
      })
    }
  } else if (userMarker) {
    map.removeLayer(userMarker)
    userMarker = null
  }
}

// Reactividad a cambios en la búsqueda
watch(
  () => props.searchQuery,
  () => {
    fetchOffersInViewport()
  }
)

// Reactividad a cambios de ubicación de usuario
watch(
  () => [props.userLat, props.userLng],
  ([newLat, newLng]) => {
    updateUserMarker()
    if (map && newLat != null && newLng != null) {
      map.setView([newLat, newLng], map.getZoom())
    }
  }
)

onMounted(() => {
  initMap()
})

onUnmounted(() => {
  clearTimeout(moveDebounceTimer)
  clearTimeout(statusTimer)
  if (abortController) {
    abortController.abort()
  }

  if (map) {
    map.off()
    map.remove()
    map = null
    userMarker = null
    offersLayerGroup = null
    offersById = {}
  }
})
</script>

<style scoped>
.offers-map-wrapper {
  position: relative;
  width: 100%;
}

.map-container {
  width: 100%;
  height: 520px;
  border-radius: 20px;
  overflow: hidden;
  border: 1px solid var(--color-border-subtle);
  background-color: var(--color-canvas);
}

:deep(.custom-store-pin) {
  background: none !important;
  border: none !important;
}

:deep(.store-pin-wrapper) {
  filter: drop-shadow(0 4px 6px rgba(70, 51, 79, 0.25));
  transition: transform 0.15s ease;
  cursor: pointer;
  display: flex;
  justify-content: center;
  align-items: center;
}

:deep(.store-pin-wrapper:hover) {
  transform: scale(1.18);
}

:deep(.leaflet-control-attribution) {
  background-color: rgba(255, 255, 255, 0.85) !important;
  color: var(--color-content-secondary) !important;
  font-size: 0.65rem !important;
}

:deep(.leaflet-control-attribution a) {
  color: var(--color-brand) !important;
}

:deep(.leaflet-bar a) {
  background-color: var(--color-surface) !important;
  color: var(--color-content) !important;
  border-bottom: 1px solid var(--color-border-subtle) !important;
}

:deep(.leaflet-bar a:hover) {
  background-color: var(--color-canvas) !important;
  color: var(--color-brand) !important;
}

/* Badge flotante de estado en el centro superior del mapa */
.map-status-badge {
  position: absolute;
  top: 14px;
  left: 50%;
  transform: translateX(-50%);
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background-color: rgba(255, 255, 255, 0.95);
  border: 1px solid var(--color-border-subtle);
  border-radius: 20px;
  padding: 6px 16px;
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--color-content);
  box-shadow: 0 4px 16px rgba(70, 51, 79, 0.08);
  z-index: 1000;
  pointer-events: none;
  backdrop-filter: blur(6px);
}

.map-status-badge.searching {
  border-color: var(--color-brand);
  color: var(--color-brand);
}

.spinner-dot {
  width: 8px;
  height: 8px;
  background-color: var(--color-brand);
  border-radius: 50%;
  animation: pulse-spinner 1.2s infinite ease-in-out;
}

@keyframes pulse-spinner {
  0%, 100% {
    transform: scale(0.6);
    opacity: 0.4;
  }
  50% {
    transform: scale(1.3);
    opacity: 1;
  }
}

.fade-badge-enter-active,
.fade-badge-leave-active {
  transition: all 0.25s ease;
}

.fade-badge-enter-from,
.fade-badge-leave-to {
  opacity: 0;
  transform: translate(-50%, -10px);
}

/* Leyenda inferior */
.map-legend {
  position: absolute;
  bottom: 12px;
  right: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
  background-color: rgba(255, 255, 255, 0.95);
  border: 1px solid var(--color-border-subtle);
  border-radius: 12px;
  padding: 6px 14px;
  font-size: 0.75rem;
  font-weight: 500;
  color: var(--color-content-secondary);
  z-index: 500;
  pointer-events: none;
  backdrop-filter: blur(4px);
  box-shadow: 0 4px 12px rgba(70, 51, 79, 0.08);
}

.legend-item {
  display: flex;
  align-items: center;
  gap: 6px;
}

.user-legend-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background-color: var(--color-brand);
  border: 2px solid var(--color-surface);
  box-shadow: 0 0 0 1px rgba(70, 51, 79, 0.35);
}

.store-legend-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background-color: var(--color-content-strong);
  border: 2px solid var(--color-surface);
  box-shadow: 0 0 0 1px rgba(70, 51, 79, 0.25);
}

.legend-separator {
  color: var(--color-border-subtle);
  margin-left: 2px;
}

/* Estilos para el marcador del usuario */
:deep(.user-marker-icon) {
  background: none !important;
  border: none !important;
}

:deep(.user-marker-dot) {
  width: 16px;
  height: 16px;
  background-color: var(--color-brand);
  border: 3px solid var(--color-surface);
  border-radius: 50%;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  box-shadow: 0 0 0 2px rgba(70, 51, 79, 0.45), 0 3px 10px rgba(70, 51, 79, 0.45);
  z-index: 2;
}

:deep(.user-marker-pulse) {
  width: 24px;
  height: 24px;
  background-color: rgba(242, 79, 19, 0.3);
  border-radius: 50%;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  animation: pulse-ring 2s ease-out infinite;
  z-index: 1;
}

@keyframes pulse-ring {
  0% {
    transform: translate(-50%, -50%) scale(1);
    opacity: 0.6;
  }
  100% {
    transform: translate(-50%, -50%) scale(2.8);
    opacity: 0;
  }
}

/* Popup de Leaflet personalizado */
:deep(.leaflet-popup-content-wrapper) {
  background-color: var(--color-surface) !important;
  border: 1px solid var(--color-border-subtle) !important;
  border-radius: 18px !important;
  box-shadow: 0 10px 25px rgba(70, 51, 79, 0.12) !important;
  padding: 0 !important;
}

:deep(.leaflet-popup-content) {
  margin: 12px 16px !important;
  line-height: 1.4 !important;
}

:deep(.leaflet-popup-tip) {
  background-color: var(--color-surface) !important;
  border: 1px solid var(--color-border-subtle) !important;
}

:deep(.leaflet-popup-close-button) {
  color: var(--color-content-secondary) !important;
  padding: 6px 8px 0 0 !important;
}

:deep(.leaflet-popup-close-button:hover) {
  color: var(--color-content) !important;
}
</style>

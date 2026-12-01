<script setup>
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import { createMapTileLayer } from '@/lib/helpers/mapTheme';
import { calculateDistance, formatDistance } from '@/lib/helpers/geo';
import BaseIcon from '@/components/ui/atoms/BaseIcon.vue';

const props = defineProps({
  establishmentName: {
    type: String,
    default: 'Establecimiento',
  },
  establishmentAddress: {
    type: String,
    default: '',
  },
  establishmentLat: {
    type: [Number, String],
    default: null,
  },
  establishmentLng: {
    type: [Number, String],
    default: null,
  },
  userLat: {
    type: [Number, String],
    default: null,
  },
  userLng: {
    type: [Number, String],
    default: null,
  },
  height: {
    type: String,
    default: '240px',
  },
});

const mapContainer = ref(null);
let map = null;
let storeMarker = null;
let userMarker = null;
let routeLine = null;
let resizeObserver = null;

const parsedStoreCoords = computed(() => {
  if (props.establishmentLat == null || props.establishmentLng == null) return null;
  const lat = Number(props.establishmentLat);
  const lng = Number(props.establishmentLng);
  if (!Number.isFinite(lat) || !Number.isFinite(lng)) return null;
  return [lat, lng];
});

const parsedUserCoords = computed(() => {
  if (props.userLat == null || props.userLng == null) return null;
  const lat = Number(props.userLat);
  const lng = Number(props.userLng);
  if (!Number.isFinite(lat) || !Number.isFinite(lng)) return null;
  return [lat, lng];
});

const distanceText = computed(() => {
  if (!parsedStoreCoords.value || !parsedUserCoords.value) return '';
  const km = calculateDistance(
    parsedUserCoords.value[0],
    parsedUserCoords.value[1],
    parsedStoreCoords.value[0],
    parsedStoreCoords.value[1]
  );
  return formatDistance(km);
});

const directionsUrl = computed(() => {
  if (!parsedStoreCoords.value) return '';
  const [destLat, destLng] = parsedStoreCoords.value;
  const params = new URLSearchParams({
    api: '1',
    destination: `${destLat},${destLng}`,
  });
  if (parsedUserCoords.value) {
    params.set('origin', `${parsedUserCoords.value[0]},${parsedUserCoords.value[1]}`);
  }
  return `https://www.google.com/maps/dir/?${params.toString()}`;
});

function createStoreIcon() {
  return L.divIcon({
    className: 'detail-store-pin',
    html: `
      <div style="filter: drop-shadow(0 4px 8px rgba(70, 51, 79, 0.4));">
        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="44" viewBox="0 0 34 44" fill="none">
          <path d="M17 1.5C8.43959 1.5 1.5 8.43959 1.5 17C1.5 26.8 17 42 17 42C17 42 32.5 26.8 32.5 17C32.5 8.43959 25.5604 1.5 17 1.5Z" fill="var(--color-content-strong)" stroke="var(--color-surface)" stroke-width="2.5"/>
          <circle cx="17" cy="16.5" r="6" fill="var(--color-rescue)"/>
        </svg>
      </div>
    `,
    iconSize: [34, 44],
    iconAnchor: [17, 42],
    popupAnchor: [0, -38],
  });
}

function createUserIcon() {
  return L.divIcon({
    className: 'detail-user-marker-icon',
    html: `
      <div class="detail-user-pulse"></div>
      <div class="detail-user-dot"></div>
    `,
    iconSize: [24, 24],
    iconAnchor: [12, 12],
    popupAnchor: [0, -12],
  });
}

function buildStorePopupNode() {
  const wrapper = document.createElement('div');
  wrapper.style.minWidth = '160px';

  const title = document.createElement('p');
  title.textContent = props.establishmentName || 'Establecimiento';
  title.style.fontWeight = '700';
  title.style.fontSize = '13px';
  title.style.margin = '0 0 2px 0';
  title.style.color = 'var(--color-content-strong)';
  wrapper.appendChild(title);

  if (props.establishmentAddress) {
    const addr = document.createElement('p');
    addr.textContent = props.establishmentAddress;
    addr.style.fontSize = '11px';
    addr.style.margin = '0';
    addr.style.color = 'var(--color-content-secondary)';
    wrapper.appendChild(addr);
  }

  return wrapper;
}

function buildUserPopupNode() {
  const label = document.createElement('p');
  label.textContent = 'Tu ubicación actual';
  label.style.fontWeight = '600';
  label.style.fontSize = '12px';
  label.style.margin = '0';
  label.style.color = 'var(--color-content-strong)';
  return label;
}

function syncMarkersAndViewport() {
  if (!map || !parsedStoreCoords.value) return;

  if (storeMarker) {
    storeMarker.setLatLng(parsedStoreCoords.value);
    storeMarker.setPopupContent(buildStorePopupNode());
  } else {
    storeMarker = L.marker(parsedStoreCoords.value, { icon: createStoreIcon() })
      .addTo(map)
      .bindPopup(buildStorePopupNode());
  }

  if (parsedUserCoords.value) {
    if (userMarker) {
      userMarker.setLatLng(parsedUserCoords.value);
    } else {
      userMarker = L.marker(parsedUserCoords.value, { icon: createUserIcon() })
        .addTo(map)
        .bindPopup(buildUserPopupNode());
    }

    const linePoints = [parsedUserCoords.value, parsedStoreCoords.value];
    if (routeLine) {
      routeLine.setLatLngs(linePoints);
    } else {
      routeLine = L.polyline(linePoints, {
        color: '#46334F',
        weight: 2.5,
        opacity: 0.78,
        dashArray: '6, 8',
      }).addTo(map);
    }

    const bounds = L.latLngBounds(linePoints);
    map.fitBounds(bounds, { padding: [44, 44], maxZoom: 16 });
  } else {
    if (userMarker) {
      map.removeLayer(userMarker);
      userMarker = null;
    }
    if (routeLine) {
      map.removeLayer(routeLine);
      routeLine = null;
    }
    map.setView(parsedStoreCoords.value, 15);
  }
}

function initMap() {
  if (!mapContainer.value || !parsedStoreCoords.value || map) return;

  map = L.map(mapContainer.value, {
    center: parsedStoreCoords.value,
    zoom: 15,
    scrollWheelZoom: true,
    zoomControl: true,
  });

  createMapTileLayer().addTo(map);
  syncMarkersAndViewport();

  if (typeof ResizeObserver !== 'undefined') {
    resizeObserver = new ResizeObserver(() => {
      if (map) map.invalidateSize();
    });
    resizeObserver.observe(mapContainer.value);
  }
}

function destroyMap() {
  if (resizeObserver) {
    resizeObserver.disconnect();
    resizeObserver = null;
  }
  if (map) {
    map.remove();
    map = null;
  }
  storeMarker = null;
  userMarker = null;
  routeLine = null;
}

onMounted(async () => {
  await nextTick();
  initMap();
});

watch(
  [parsedStoreCoords, parsedUserCoords, () => props.establishmentName, () => props.establishmentAddress],
  async () => {
    if (!parsedStoreCoords.value) {
      destroyMap();
      return;
    }
    await nextTick();
    if (!map) {
      initMap();
    } else {
      syncMarkersAndViewport();
    }
  }
);

onUnmounted(() => {
  destroyMap();
});
</script>

<template>
  <div
    v-if="parsedStoreCoords"
    class="rounded-2xl border border-border-subtle bg-surface overflow-hidden shadow-2xs"
  >
    <!-- Encabezado compacto con distancia y link externo -->
    <div class="px-4 py-3 flex items-center justify-between gap-3 flex-wrap border-b border-border-subtle bg-canvas/50">
      <div class="flex items-center gap-2 min-w-0">
        <BaseIcon name="pin" size="sm" class="text-brand shrink-0" />
        <div class="min-w-0">
          <p class="text-xs font-bold text-content-strong truncate">
            Ubicación del local
          </p>
          <p class="text-[11px] text-content-secondary truncate">
            <template v-if="distanceText">
              Estás {{ distanceText.toLowerCase() }} del establecimiento
            </template>
            <template v-else>
              Activá tu ubicación para ver tu distancia al local
            </template>
          </p>
        </div>
      </div>

      <a
        v-if="directionsUrl"
        :href="directionsUrl"
        target="_blank"
        rel="noopener noreferrer"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-border-subtle bg-surface hover:border-brand text-xs font-semibold text-content hover:text-brand transition-colors shrink-0"
      >
        <span>Cómo llegar</span>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
        </svg>
      </a>
    </div>

    <!-- Contenedor aislado para que los z-index internos de Leaflet no tapen navbars ni modales -->
    <div class="relative isolate w-full" :style="{ height }">
      <div ref="mapContainer" class="w-full h-full"></div>

      <!-- Leyenda flotante -->
      <div class="absolute bottom-3 left-3 z-[450] flex items-center gap-2.5 bg-surface/95 backdrop-blur-xs border border-border-subtle rounded-xl px-3 py-1.5 text-[11px] font-medium text-content-strong shadow-sm pointer-events-none">
        <span v-if="parsedUserCoords" class="inline-flex items-center gap-1.5">
          <span class="w-3 h-3 rounded-full bg-brand border-2 border-surface ring-1 ring-content-strong/30"></span>
          Tu ubicación
          <span class="text-border-subtle">·</span>
        </span>
        <span class="inline-flex items-center gap-1.5">
          <span class="w-3 h-3 rounded-full bg-content-strong border-2 border-surface ring-1 ring-content-strong/25"></span>
          Local
        </span>
      </div>
    </div>
  </div>
</template>

<style scoped>
:deep(.detail-user-marker-icon) {
  background: none !important;
  border: none !important;
}

:deep(.detail-user-dot) {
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

:deep(.detail-user-pulse) {
  width: 24px;
  height: 24px;
  background-color: rgba(242, 79, 19, 0.3);
  border-radius: 50%;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  animation: detail-pulse-ring 2s ease-out infinite;
  z-index: 1;
}

@keyframes detail-pulse-ring {
  0% {
    transform: translate(-50%, -50%) scale(1);
    opacity: 0.65;
  }
  100% {
    transform: translate(-50%, -50%) scale(2.6);
    opacity: 0;
  }
}

:deep(.leaflet-popup-content-wrapper) {
  background-color: var(--color-surface) !important;
  border: 1px solid var(--color-border-subtle) !important;
  border-radius: 14px !important;
  box-shadow: 0 8px 20px rgba(70, 51, 79, 0.14) !important;
}

:deep(.leaflet-popup-tip) {
  background-color: var(--color-surface) !important;
}
</style>

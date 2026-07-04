<script setup lang="ts">
const props = defineProps<{
  latitude?: number
  longitude?: number
  city?: string
  area?: string
}>()

const mapUrl = computed(() => {
  if (props.latitude != null && props.longitude != null) {
    const lat = props.latitude
    const lng = props.longitude
    const delta = 0.02
    const bbox = `${lng - delta},${lat - delta},${lng + delta},${lat + delta}`
    return `https://www.openstreetmap.org/export/embed.html?bbox=${encodeURIComponent(bbox)}&layer=mapnik&marker=${lat},${lng}`
  }
  if (props.city) {
    const q = [props.area, props.city].filter(Boolean).join(', ')
    return `https://www.openstreetmap.org/export/embed.html?bbox=46.5,24.5,47.0,25.0&layer=mapnik`
  }
  return null
})

const externalLink = computed(() => {
  if (props.latitude != null && props.longitude != null) {
    return `https://www.openstreetmap.org/?mlat=${props.latitude}&mlon=${props.longitude}#map=14/${props.latitude}/${props.longitude}`
  }
  if (props.city) {
    return `https://www.openstreetmap.org/search?query=${encodeURIComponent([props.area, props.city].filter(Boolean).join(', '))}`
  }
  return null
})
</script>

<template>
  <div v-if="mapUrl" class="card overflow-hidden">
    <iframe
      :src="mapUrl"
      class="h-56 w-full border-0 sm:h-72"
      loading="lazy"
      title="Map"
    />
    <div
      v-if="city || area"
      class="flex items-center justify-between border-t border-surface-200 px-4 py-3 text-sm"
    >
      <span class="text-surface-800">{{ [area, city].filter(Boolean).join(', ') }}</span>
      <a
        v-if="externalLink"
        :href="externalLink"
        target="_blank"
        rel="noopener noreferrer"
        class="font-medium text-brand-600 hover:underline"
      >
        Open map
      </a>
    </div>
  </div>
  <div
    v-else-if="city"
    class="card flex h-40 items-center justify-center text-sm text-surface-800/60"
  >
    {{ city }}
  </div>
</template>

<template>
  <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-200">
    <RouterLink
      :to="`/locais/${place.id}`"
      class="block focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 rounded-lg"
      :aria-label="`Ver detalhes do ${place.name}`"
    >
      <div class="p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-2">
          {{ place.name }}
        </h2>
        
        <p class="text-sm text-gray-600 mb-3">
          <span class="sr-only">Endereço:</span>
          {{ place.address }}
        </p>

        <div class="flex items-center mb-3">
          <span class="sr-only">Avaliação:</span>
          <div class="flex items-center" role="img" :aria-label="ratingLabel">
            <svg
              v-for="n in 5"
              :key="n"
              class="h-5 w-5"
              :class="n <= Math.round(place.avg_rating || 0) ? 'text-yellow-400' : 'text-gray-300'"
              fill="currentColor"
              viewBox="0 0 20 20"
              aria-hidden="true"
            >
              <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
            </svg>
          </div>
          <span class="ml-2 text-sm text-gray-600">
            ({{ place.approved_reviews_count }} {{ reviewsText }})
          </span>
        </div>

        <div class="flex items-center">
          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 capitalize">
            <span class="sr-only">Tipo de local:</span>
            {{ place.place_type }}
          </span>
        </div>
      </div>
    </RouterLink>
  </article>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  place: {
    type: Object,
    required: true,
  },
})

const ratingLabel = computed(() => {
  const rating = props.place.avg_rating || 0
  return `${rating.toFixed(1)} de 5 estrelas`
})

const reviewsText = computed(() => {
  return props.place.approved_reviews_count === 1 ? 'avaliação' : 'avaliações'
})
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <div class="px-4 sm:px-0">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">
          Locais Acessíveis
        </h1>

        <!-- Filters -->
        <PlaceFilters
          v-model:placeType="filters.place_type"
          v-model:categories="filters.category"
          v-model:sort="filters.sort"
          @filter="applyFilters"
        />

        <!-- Loading state -->
        <div
          v-if="placesStore.loading"
          role="status"
          aria-live="polite"
          class="text-center py-12"
        >
          <p class="text-gray-600">Carregando locais...</p>
        </div>

        <!-- Empty state -->
        <div
          v-else-if="!placesStore.loading && placesStore.places.length === 0"
          class="text-center py-12"
        >
          <p class="text-gray-600">Nenhum local encontrado.</p>
        </div>

        <!-- Places grid -->
        <div
          v-else
          class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
        >
          <PlaceCard
            v-for="place in placesStore.places"
            :key="place.id"
            :place="place"
          />
        </div>

        <!-- Pagination -->
        <nav
          v-if="placesStore.pagination.lastPage > 1"
          aria-label="Paginação"
          class="mt-8 flex justify-center"
        >
          <div class="flex space-x-2">
            <button
              v-for="page in displayedPages"
              :key="page"
              @click="goToPage(page)"
              :disabled="page === placesStore.pagination.currentPage"
              :aria-current="page === placesStore.pagination.currentPage ? 'page' : undefined"
              :aria-label="`Ir para página ${page}`"
              class="px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
              :class="{
                'bg-indigo-600 text-white border-indigo-600': page === placesStore.pagination.currentPage,
                'bg-white text-gray-700 border-gray-300 hover:bg-gray-50': page !== placesStore.pagination.currentPage,
              }"
            >
              {{ page }}
            </button>
          </div>
        </nav>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { usePlacesStore } from '../stores/places'
import PlaceCard from '../components/PlaceCard.vue'
import PlaceFilters from '../components/PlaceFilters.vue'

const placesStore = usePlacesStore()

const filters = ref({
  place_type: null,
  category: [],
  sort: 'created_at_desc',
})

const displayedPages = computed(() => {
  const current = placesStore.pagination.currentPage
  const last = placesStore.pagination.lastPage
  const delta = 2
  const pages = []

  for (let i = Math.max(1, current - delta); i <= Math.min(last, current + delta); i++) {
    pages.push(i)
  }

  return pages
})

const applyFilters = () => {
  placesStore.setFilters(filters.value)
  placesStore.fetchPlaces()
}

const goToPage = (page) => {
  placesStore.fetchPlaces({ page })
}

onMounted(() => {
  placesStore.fetchPlaces()
})
</script>

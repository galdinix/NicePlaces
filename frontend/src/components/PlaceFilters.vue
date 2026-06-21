<template>
  <section class="bg-white p-6 rounded-lg shadow-md mb-6" aria-labelledby="filters-heading">
    <h2 id="filters-heading" class="text-lg font-semibold text-gray-900 mb-4">
      Filtros
    </h2>

    <form @submit.prevent="applyFilters" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
      <!-- Place Type Filter -->
      <div>
        <label for="place-type" class="block text-sm font-medium text-gray-700 mb-1">
          Tipo de Local
        </label>
        <select
          id="place-type"
          v-model="localPlaceType"
          class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        >
          <option :value="null">Todos os tipos</option>
          <option value="restaurante">Restaurante</option>
          <option value="museu">Museu</option>
          <option value="parque">Parque</option>
          <option value="shopping">Shopping</option>
          <option value="hospital">Hospital</option>
        </select>
      </div>

      <!-- Sort Filter -->
      <div>
        <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">
          Ordenar por
        </label>
        <select
          id="sort"
          v-model="localSort"
          class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        >
          <option value="created_at_desc">Mais recentes</option>
          <option value="rating_desc">Melhor avaliados</option>
          <option value="rating_asc">Pior avaliados</option>
        </select>
      </div>

      <!-- Submit Button -->
      <div class="flex items-end">
        <button
          type="submit"
          class="w-full px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
        >
          Aplicar Filtros
        </button>
      </div>
    </form>

    <!-- Accessibility Categories -->
    <fieldset class="mt-4">
      <legend class="text-sm font-medium text-gray-700 mb-2">
        Categorias de Acessibilidade
      </legend>
      <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        <div
          v-for="category in accessibilityCategories"
          :key="category.value"
          class="relative flex items-start"
        >
          <div class="flex items-center h-5">
            <input
              :id="`category-${category.value}`"
              v-model="localCategories"
              :value="category.value"
              type="checkbox"
              class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-2 focus:ring-indigo-500"
              @change="applyFilters"
            />
          </div>
          <div class="ml-3 text-sm">
            <label
              :for="`category-${category.value}`"
              class="font-medium text-gray-700 cursor-pointer"
            >
              {{ category.label }}
            </label>
          </div>
        </div>
      </div>
    </fieldset>
  </section>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  placeType: {
    type: String,
    default: null,
  },
  categories: {
    type: Array,
    default: () => [],
  },
  sort: {
    type: String,
    default: 'created_at_desc',
  },
})

const emit = defineEmits(['update:placeType', 'update:categories', 'update:sort', 'filter'])

const localPlaceType = ref(props.placeType)
const localCategories = ref([...props.categories])
const localSort = ref(props.sort)

const accessibilityCategories = [
  { value: 'fisica', label: 'Física' },
  { value: 'visual', label: 'Visual' },
  { value: 'auditiva', label: 'Auditiva' },
  { value: 'intelectual', label: 'Intelectual' },
]

watch(localPlaceType, (value) => {
  emit('update:placeType', value)
})

watch(localCategories, (value) => {
  emit('update:categories', value)
}, { deep: true })

watch(localSort, (value) => {
  emit('update:sort', value)
})

const applyFilters = () => {
  emit('filter')
}
</script>

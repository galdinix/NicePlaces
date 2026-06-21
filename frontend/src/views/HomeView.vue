<script setup>
import { ref, onMounted } from 'vue';
import api from '../services/axios';
import PlaceCard from '../components/PlaceCard.vue';

const places = ref([]);
const isLoading = ref(true);

// Mock de coordenada (ex: Centro de São Paulo) para teste inicial
const userLocation = ref({ lat: -23.5505, lng: -46.6333 });

const fetchNearbyPlaces = async () => {
  isLoading.value = true;
  try {
    const response = await api.get('/places/nearby', {
      params: {
        latitude: userLocation.value.lat,
        longitude: userLocation.value.lng,
        radius_km: 10
      }
    });
    places.value = response.data.data;
  } catch (error) {
    console.error('Erro ao buscar locais:', error);
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  // Em um cenário real, usaríamos a API de Geolocation do navegador aqui.
  fetchNearbyPlaces();
});
</script>

<template>
  <main class="min-h-screen bg-gray-50 p-4 md:p-8" aria-labelledby="main-title">
    <div class="max-w-4xl mx-auto">
      <header class="mb-8">
        <h1 id="main-title" class="text-3xl font-extrabold text-gray-900 mb-2">Locais Acessíveis Próximos</h1>
        <p class="text-gray-600">Descubra estabelecimentos avaliados pela comunidade.</p>
      </header>

      <div v-if="isLoading" class="flex justify-center py-12" aria-live="polite">
        <p class="text-gray-500 font-medium">Buscando locais perto de você...</p>
      </div>

      <div v-else-if="places.length === 0" class="text-center py-12 bg-white rounded-2xl border border-gray-100" aria-live="polite">
        <p class="text-gray-500">Nenhum local encontrado em um raio de 10km.</p>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Renderiza os componentes PlaceCard acessíveis -->
        <PlaceCard 
          v-for="place in places" 
          :key="place.id" 
          :place="place" 
        />
      </div>
    </div>
  </main>
</template>

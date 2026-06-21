import { defineStore } from 'pinia'
import api from '../services/axios'

export const usePlacesStore = defineStore('places', {
  state: () => ({
    places: [],
    currentPlace: null,
    pagination: {
      currentPage: 1,
      lastPage: 1,
      perPage: 15,
      total: 0,
    },
    filters: {
      place_type: null,
      category: [],
      sort: 'created_at_desc',
    },
    loading: false,
  }),

  getters: {
    filteredPlaces: (state) => {
      return state.places
    },
  },

  actions: {
    async fetchPlaces(params = {}) {
      this.loading = true
      try {
        const response = await api.get('/places', {
          params: {
            ...this.filters,
            ...params,
            page: params.page || this.pagination.currentPage,
          },
        })
        
        this.places = response.data.data
        
        if (response.data.meta) {
          this.pagination = {
            currentPage: response.data.meta.current_page,
            lastPage: response.data.meta.last_page,
            perPage: response.data.meta.per_page,
            total: response.data.meta.total,
          }
        }
        
        return response.data
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchPlace(id) {
      this.loading = true
      try {
        const response = await api.get(`/places/${id}`)
        this.currentPlace = response.data.place
        return response.data.place
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    async createPlace(data) {
      this.loading = true
      try {
        const response = await api.post('/places', data)
        return response.data
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchNearby(coords, radius = 5) {
      this.loading = true
      try {
        const response = await api.get('/places/nearby', {
          params: {
            latitude: coords.latitude,
            longitude: coords.longitude,
            radius,
          },
        })
        
        this.places = response.data.data
        
        if (response.data.meta) {
          this.pagination = {
            currentPage: response.data.meta.current_page,
            lastPage: response.data.meta.last_page,
            perPage: response.data.meta.per_page,
            total: response.data.meta.total,
          }
        }
        
        return response.data
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    setFilters(newFilters) {
      this.filters = { ...this.filters, ...newFilters }
    },

    clearFilters() {
      this.filters = {
        place_type: null,
        category: [],
        sort: 'created_at_desc',
      }
    },
  },
})

import { defineStore } from 'pinia'
import api from '../services/axios'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    loading: false,
  }),
  
  getters: {
    isAuthenticated: (state) => state.user !== null,
    isAdmin: (state) => state.user?.is_admin === true,
  },
  
  actions: {
    async register(data) {
      this.loading = true
      try {
        const response = await api.post('/auth/register', data)
        this.user = response.data.user
        return response.data
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    async login(credentials) {
      this.loading = true
      try {
        const response = await api.post('/auth/login', credentials)
        this.user = response.data.user
        return response.data
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    async logout() {
      this.loading = true
      try {
        await api.post('/auth/logout')
        this.user = null
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchUser() {
      this.loading = true
      try {
        const response = await api.get('/user')
        this.user = response.data.user
        return response.data.user
      } catch (error) {
        this.user = null
        throw error
      } finally {
        this.loading = false
      }
    },
  },
})

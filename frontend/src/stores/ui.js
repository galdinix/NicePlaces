import { defineStore } from 'pinia'

export const useUiStore = defineStore('ui', {
  state: () => ({
    toasts: [],
    modalOpen: false,
  }),

  actions: {
    addToast(message, type = 'info') {
      const id = Date.now()
      this.toasts.push({
        id,
        message,
        type, // 'success', 'error', 'warning', 'info'
      })

      // Auto-remove after 5 seconds
      setTimeout(() => {
        this.clearToast(id)
      }, 5000)

      return id
    },

    clearToast(id) {
      const index = this.toasts.findIndex((t) => t.id === id)
      if (index !== -1) {
        this.toasts.splice(index, 1)
      }
    },

    openModal() {
      this.modalOpen = true
    },

    closeModal() {
      this.modalOpen = false
    },
  },
})

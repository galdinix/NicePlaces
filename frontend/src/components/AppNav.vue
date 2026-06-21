<template>
  <nav class="bg-white shadow-sm" aria-label="Navegação principal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex">
          <RouterLink
            to="/"
            class="flex-shrink-0 flex items-center font-bold text-xl text-indigo-600 hover:text-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 rounded"
          >
            Nice Places
          </RouterLink>
          
          <div class="hidden sm:ml-6 sm:flex sm:space-x-4">
            <RouterLink
              to="/locais"
              class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
              :class="{ 'bg-gray-100 text-gray-900': $route.name === 'places' }"
            >
              Locais
            </RouterLink>
            
            <RouterLink
              v-if="authStore.isAuthenticated"
              to="/locais/novo"
              class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
              :class="{ 'bg-gray-100 text-gray-900': $route.name === 'place-create' }"
            >
              Adicionar Local
            </RouterLink>
            
            <RouterLink
              v-if="authStore.isAdmin"
              to="/admin/moderacao"
              class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
              :class="{ 'bg-gray-100 text-gray-900': $route.name === 'admin-moderation' }"
            >
              Moderação
            </RouterLink>
          </div>
        </div>
        
        <div class="flex items-center space-x-2">
          <template v-if="authStore.isAuthenticated">
            <span class="text-sm text-gray-700">
              Olá, {{ authStore.user?.name }}
            </span>
            <button
              @click="handleLogout"
              class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
              Sair
            </button>
          </template>
          <template v-else>
            <RouterLink
              to="/login"
              class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
              Entrar
            </RouterLink>
            <RouterLink
              to="/cadastro"
              class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
              Cadastrar
            </RouterLink>
          </template>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { useAuthStore } from '../stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

const handleLogout = async () => {
  try {
    await authStore.logout()
    router.push('/')
  } catch (error) {
    console.error('Erro ao sair:', error)
  }
}
</script>

<template>
  <main class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div>
        <h1 class="text-center text-3xl font-extrabold text-gray-900">
          Criar Conta no Nice Places
        </h1>
        <p class="mt-2 text-center text-sm text-gray-600">
          Ou
          <RouterLink
            to="/login"
            class="font-medium text-indigo-600 hover:text-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded px-1"
          >
            faça login na sua conta existente
          </RouterLink>
        </p>
      </div>

      <form @submit.prevent="handleSubmit" class="mt-8 space-y-6" novalidate>
        <div
          v-if="errorMessage"
          role="alert"
          aria-live="assertive"
          class="rounded-md bg-red-50 p-4 border-l-4 border-red-400"
        >
          <p class="text-sm text-red-700">
            {{ errorMessage }}
          </p>
        </div>

        <div class="space-y-4">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
              Nome completo
            </label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              autocomplete="name"
              required
              aria-required="true"
              :aria-invalid="errors.name ? 'true' : 'false'"
              :aria-describedby="errors.name ? 'name-error' : undefined"
              class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              :class="{ 'border-red-500': errors.name }"
              placeholder="João Silva"
            />
            <p
              v-if="errors.name"
              id="name-error"
              class="mt-1 text-sm text-red-600"
              role="alert"
            >
              {{ errors.name }}
            </p>
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
              E-mail
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              autocomplete="email"
              required
              aria-required="true"
              :aria-invalid="errors.email ? 'true' : 'false'"
              :aria-describedby="errors.email ? 'email-error' : undefined"
              class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              :class="{ 'border-red-500': errors.email }"
              placeholder="seu@email.com"
            />
            <p
              v-if="errors.email"
              id="email-error"
              class="mt-1 text-sm text-red-600"
              role="alert"
            >
              {{ errors.email }}
            </p>
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
              Senha
            </label>
            <input
              id="password"
              v-model="form.password"
              type="password"
              autocomplete="new-password"
              required
              aria-required="true"
              :aria-invalid="errors.password ? 'true' : 'false'"
              :aria-describedby="errors.password ? 'password-error password-hint' : 'password-hint'"
              class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              :class="{ 'border-red-500': errors.password }"
              placeholder="Mínimo 8 caracteres"
            />
            <p id="password-hint" class="mt-1 text-xs text-gray-500">
              A senha deve ter no mínimo 8 caracteres
            </p>
            <p
              v-if="errors.password"
              id="password-error"
              class="mt-1 text-sm text-red-600"
              role="alert"
            >
              {{ errors.password }}
            </p>
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
              Confirmar senha
            </label>
            <input
              id="password_confirmation"
              v-model="form.password_confirmation"
              type="password"
              autocomplete="new-password"
              required
              aria-required="true"
              :aria-invalid="errors.password_confirmation ? 'true' : 'false'"
              :aria-describedby="errors.password_confirmation ? 'password-confirmation-error' : undefined"
              class="appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              :class="{ 'border-red-500': errors.password_confirmation }"
              placeholder="Digite a senha novamente"
            />
            <p
              v-if="errors.password_confirmation"
              id="password-confirmation-error"
              class="mt-1 text-sm text-red-600"
              role="alert"
            >
              {{ errors.password_confirmation }}
            </p>
          </div>
        </div>

        <div>
          <button
            type="submit"
            :disabled="loading"
            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
            :aria-busy="loading"
          >
            <span v-if="loading" aria-live="polite">Criando conta...</span>
            <span v-else>Criar conta</span>
          </button>
        </div>
      </form>
    </div>
  </main>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useUiStore } from '../stores/ui'

const router = useRouter()
const authStore = useAuthStore()
const uiStore = useUiStore()

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const errors = ref({})
const errorMessage = ref('')
const loading = ref(false)

const validateForm = () => {
  errors.value = {}
  
  if (!form.value.name) {
    errors.value.name = 'O nome é obrigatório'
  } else if (form.value.name.length > 255) {
    errors.value.name = 'O nome não pode ter mais de 255 caracteres'
  }
  
  if (!form.value.email) {
    errors.value.email = 'O e-mail é obrigatório'
  } else if (!/\S+@\S+\.\S+/.test(form.value.email)) {
    errors.value.email = 'E-mail inválido'
  }
  
  if (!form.value.password) {
    errors.value.password = 'A senha é obrigatória'
  } else if (form.value.password.length < 8) {
    errors.value.password = 'A senha deve ter no mínimo 8 caracteres'
  }
  
  if (!form.value.password_confirmation) {
    errors.value.password_confirmation = 'Confirme sua senha'
  } else if (form.value.password !== form.value.password_confirmation) {
    errors.value.password_confirmation = 'As senhas não coincidem'
  }
  
  return Object.keys(errors.value).length === 0
}

const handleSubmit = async () => {
  errorMessage.value = ''
  
  if (!validateForm()) {
    return
  }
  
  loading.value = true
  
  try {
    await authStore.register(form.value)
    uiStore.addToast('Conta criada com sucesso!', 'success')
    router.push('/')
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Erro ao criar conta. Tente novamente.'
    
    if (error.response?.data?.errors) {
      errors.value = error.response.data.errors
    }
  } finally {
    loading.value = false
  }
}
</script>

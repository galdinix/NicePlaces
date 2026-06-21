import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import HomeView from '../views/HomeView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('../views/LoginView.vue'),
      meta: { requiresGuest: true },
    },
    {
      path: '/cadastro',
      name: 'register',
      component: () => import('../views/RegisterView.vue'),
      meta: { requiresGuest: true },
    },
    {
      path: '/locais',
      name: 'places',
      component: () => import('../views/PlaceListView.vue'),
    },
    {
      path: '/locais/novo',
      name: 'place-create',
      component: () => import('../views/PlaceCreateView.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/locais/:id',
      name: 'place-detail',
      component: () => import('../views/PlaceDetailView.vue'),
    },
    {
      path: '/admin/moderacao',
      name: 'admin-moderation',
      component: () => import('../views/ModerationView.vue'),
      meta: { requiresAuth: true, requiresAdmin: true },
    },
  ],
})

// Navigation guards
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore()

  // Try to fetch user if not loaded
  if (!authStore.user && !authStore.loading) {
    try {
      await authStore.fetchUser()
    } catch (error) {
      // User not authenticated
    }
  }

  // Redirect authenticated users away from guest-only routes
  if (to.meta.requiresGuest && authStore.isAuthenticated) {
    return next({ name: 'home' })
  }

  // Redirect unauthenticated users to login
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    return next({ name: 'login' })
  }

  // Redirect non-admin users away from admin routes
  if (to.meta.requiresAdmin && !authStore.isAdmin) {
    return next({ name: 'home' })
  }

  next()
})

export default router

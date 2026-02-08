import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: () => import('@/pages/Home.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: '/login',
    name: 'Login',
    component: () => import('@/pages/Auth/Login.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: '/register',
    name: 'Register',
    component: () => import('@/pages/Auth/Register.vue'),
    meta: { requiresAuth: false },
  },
  {
    path: '/restaurants',
    name: 'Restaurants',
    component: () => import('@/pages/Restaurants/Index.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/restaurants/:id',
    name: 'RestaurantDetail',
    component: () => import('@/pages/Restaurants/Detail.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/restaurants/create',
    name: 'CreateRestaurant',
    component: () => import('@/pages/Restaurants/Create.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/cart',
    name: 'Cart',
    component: () => import('@/pages/Cart.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/checkout',
    name: 'Checkout',
    component: () => import('@/pages/Checkout.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/orders',
    name: 'Orders',
    component: () => import('@/pages/Orders/Index.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/orders/:id',
    name: 'OrderDetail',
    component: () => import('@/pages/Orders/Detail.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/favorites',
    name: 'Favorites',
    component: () => import('@/pages/Favorites.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/addresses',
    name: 'Addresses',
    component: () => import('@/pages/Addresses/Index.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/profile',
    name: 'Profile',
    component: () => import('@/pages/Profile.vue'),
    meta: { requiresAuth: true },
  },
  {
    path: '/admin',
    name: 'AdminDashboard',
    component: () => import('@/pages/Admin/Dashboard.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/orders',
    name: 'AdminOrders',
    component: () => import('@/pages/Admin/Orders.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/restaurants',
    name: 'AdminRestaurants',
    component: () => import('@/pages/Admin/Restaurants.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/menu-items',
    name: 'AdminMenuItems',
    component: () => import('@/pages/Admin/MenuItems.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/menu-items/create',
    name: 'CreateMenuItem',
    component: () => import('@/pages/Admin/MenuItems/Edit.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/admin/menu-items/:id/edit',
    name: 'EditMenuItem',
    component: () => import('@/pages/Admin/MenuItems/Edit.vue'),
    meta: { requiresAuth: true, requiresAdmin: true },
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'NotFound',
    component: () => import('@/pages/NotFound.vue'),
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
  } else if (to.meta.requiresAdmin && !authStore.isAdmin) {
    next('/')
  } else if ((to.name === 'Login' || to.name === 'Register') && authStore.isAuthenticated) {
    next('/')
  } else {
    next()
  }
})

export default router

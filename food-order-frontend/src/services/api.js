import apiClient from './apiClient'

export const authService = {
  async register(data) {
    return apiClient.post('/auth/register', data)
  },

  async login(email, password) {
    return apiClient.post('/auth/login', { email, password })
  },

  async getUser() {
    return apiClient.get('/auth/user')
  },

  async logout() {
    return apiClient.post('/auth/logout')
  },

  setToken(token) {
    localStorage.setItem('auth_token', token)
  },

  getToken() {
    return localStorage.getItem('auth_token')
  },

  clearToken() {
    localStorage.removeItem('auth_token')
  },
}

export const restaurantService = {
  async getRestaurants(params = {}) {
    return apiClient.get('/restaurants', { params })
  },

  async getRestaurant(id) {
    return apiClient.get(`/restaurants/${id}`)
  },

  async createRestaurant(data) {
    return apiClient.post('/restaurants', data)
  },

  async updateRestaurant(id, data) {
    return apiClient.put(`/restaurants/${id}`, data)
  },

  async deleteRestaurant(id) {
    return apiClient.delete(`/restaurants/${id}`)
  },
}

export const menuService = {
  async getMenuItems(params = {}) {
    return apiClient.get('/menu-items', { params })
  },

  async getMenuItem(id) {
    return apiClient.get(`/menu-items/${id}`)
  },

  async createMenuItem(data) {
    return apiClient.post('/menu-items', data)
  },

  async updateMenuItem(id, data) {
    return apiClient.put(`/menu-items/${id}`, data)
  },

  async deleteMenuItem(id) {
    return apiClient.delete(`/menu-items/${id}`)
  },
}

export const cartService = {
  async getCart() {
    return apiClient.get('/cart')
  },

  async addToCart(data) {
    return apiClient.post('/cart/add', data)
  },

  async updateCartItem(itemId, data) {
    return apiClient.post(`/cart/items/${itemId}`, data)
  },

  async removeFromCart(itemId) {
    return apiClient.delete(`/cart/items/${itemId}`)
  },

  async clearCart() {
    return apiClient.delete('/cart/clear')
  },
}

export const orderService = {
  async getOrders() {
    return apiClient.get('/orders')
  },

  async getOrder(id) {
    return apiClient.get(`/orders/${id}`)
  },

  async createOrder(data) {
    return apiClient.post('/orders', data)
  },
}

export const addressService = {
  async getAddresses() {
    return apiClient.get('/addresses')
  },

  async createAddress(data) {
    return apiClient.post('/addresses', data)
  },

  async updateAddress(id, data) {
    return apiClient.put(`/addresses/${id}`, data)
  },

  async deleteAddress(id) {
    return apiClient.delete(`/addresses/${id}`)
  },
}

export const favoriteService = {
  async toggleRestaurant(restaurantId) {
    return apiClient.post(`/favorites/restaurants/${restaurantId}`)
  },

  async toggleDish(menuItemId) {
    return apiClient.post(`/favorites/dishes/${menuItemId}`)
  },

  async getFavoriteRestaurants() {
    return apiClient.get('/favorites/restaurants')
  },

  async getFavoriteDishes() {
    return apiClient.get('/favorites/dishes')
  },
}

export const paymentService = {
  async processPayment(data) {
    return apiClient.post('/payments/process', data)
  },

  async getPaymentStatus(orderId) {
    return apiClient.get(`/payments/${orderId}`)
  },
}

export const adminService = {
  async getAllOrders(params = {}) {
    return apiClient.get('/admin/orders', { params })
  },

  async getRestaurantOrders(restaurantId) {
    return apiClient.get(`/admin/orders/restaurant/${restaurantId}`)
  },

  async updateOrderStatus(orderId, data) {
    return apiClient.put(`/admin/orders/${orderId}/status`, data)
  },
}

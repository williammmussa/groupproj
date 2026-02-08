# AI Agent Instructions for Food Ordering App

## 🏗️ Architecture Overview

This is a **full-stack food ordering application** with clear separation:
- **Backend**: Laravel 12 REST API with Sanctum authentication (`food-order-api/`)
- **Frontend**: Vue 3 + Vite SPA with Pinia state management (`food-order-frontend/`)
- **Database**: 10 Eloquent models with relationships (User, Restaurant, MenuItem, Order, etc.)
- **Auth**: Token-based Sanctum (API tokens stored in `localStorage` as `auth_token`)

### Data Flow Pattern
1. User interacts with Vue component
2. Component calls API service (e.g., `menuService.getMenuItems()`)
3. Service uses `apiClient` (Axios wrapper) to make HTTP request
4. Stores (Pinia) manage app state and persist to localStorage
5. Laravel controllers handle business logic and return JSON responses

## 📁 Key Directory Structure

```
food-order-frontend/src/
├── pages/          # Route-level components (one per route)
├── components/     # Reusable UI components
├── layouts/        # AppLayout (authenticated), AuthLayout (login/register)
├── stores/         # Pinia stores (auth, cart, restaurant, order, favorite, admin)
├── services/       # API service layer (api.js exports authService, restaurantService, etc.)
├── router/         # Vue Router with role-based guards (requiresAuth, requiresAdmin)
└── assets/         # Tailwind CSS, global styles

food-order-api/app/
├── Models/         # Eloquent models (10 total) with relationships
├── Http/Controllers/Api/  # RESTful controllers for each resource
└── routes/api.php  # All endpoints with middleware (guest, auth:sanctum, can:*)
```

## 🔑 Core Patterns

### API Service Pattern
All API calls go through `src/services/api.js` - organized by domain:
```javascript
export const menuService = {
  async getMenuItems(params = {}) { return apiClient.get('/menu-items', { params }) }
  async getMenuItem(id) { return apiClient.get(`/menu-items/${id}`) }
  async createMenuItem(data) { return apiClient.post('/menu-items', data) }
  async updateMenuItem(id, data) { return apiClient.put(`/menu-items/${id}`, data) }
  async deleteMenuItem(id) { return apiClient.delete(`/menu-items/${id}`) }
}
```
- Always use named exports: `export const serviceNameService = { ... }`
- For FormData uploads (images), pass FormData directly; `apiClient` auto-detects and removes forced JSON header
- Services handle response parsing; components receive `response.data`

### Pinia Store Pattern
Stores use **Composition API style** with `defineStore('storeName', () => { ... })`
- State: `const variable = ref(initialValue)`
- Computed: `const computed = computed(() => calculation)`
- Actions: `async function actionName() { ... }`
- Return all public members at end of function
- Stores handle API calls and state mutations; components call store methods, not services directly

Example usage:
```javascript
const authStore = useAuthStore()
const user = computed(() => authStore.user)
const isAdmin = computed(() => authStore.isAdmin)
await authStore.login(email, password)
```

### Component Structure
Pages:
- Use `<AppLayout>` for authenticated pages, `<AuthLayout>` for auth pages
- Fetch data in `onMounted()` lifecycle hook
- Bind reactive state with `v-model` or `:bound-value`
- Call store methods (not services), handle errors with try/catch + alert

Forms:
- Use `<textarea>` for descriptions, `type="number"` for prices
- Form submission with `@submit.prevent="handleSubmit"`
- Validation in handler function before API call
- Show loading state with `:disabled="submitting"` button
- Use `router.push()` for navigation after success

### Route Guards
`router/index.js` uses `beforeEach` to enforce:
- `requiresAuth`: Redirects unauthenticated to `/login`
- `requiresAdmin`: Redirects non-admins to `/`
- Auth/Login/Register: Redirects authenticated users to `/`

Routes with menus/items/edit patterns pre-fill from `route.query.restaurant_id` if provided.

### Database Models & Relationships
Key pattern: Models include relationships as public methods (Eloquent convention)
- `User` has many `Order`, `Address`, `FavoriteRestaurant`, `FavoriteDish`
- `Restaurant` has many `MenuItem`, `Order`
- `MenuItem` belongs to `Restaurant`, has many `CartItem`, `OrderItem`, `FavoriteDish`
- `Cart` & `CartItem`: Session-based shopping cart
- `Order` & `OrderItem`: Immutable order records
- `Payment`: Stripe payment tracking
- `Address`: User delivery addresses

## 🎛️ Development Workflow

### Backend (Laravel)
```bash
cd food-order-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed  # Reset DB with sample data
php artisan serve                 # Runs on http://localhost:8000
```

### Frontend (Vue)
```bash
cd food-order-frontend
npm install
VITE_API_URL=http://localhost:8000/api npm run dev  # http://localhost:5173
npm run build  # Production build
```

Environment variable: `VITE_API_URL` in frontend `.env` - defaults to `http://localhost:8000/api` if not set.

## 🔐 Authentication Flow

1. User registers/logs in via `authService` → receives `token` & `user` object
2. Token stored in `localStorage` as `auth_token`
3. `apiClient` interceptor auto-adds `Authorization: Bearer {token}` to all requests
4. On 401 response: token cleared, user redirected to `/login`
5. Session restored on page load via `authStore.restoreSession()`

Role-based access (user.role):
- `'user'` - Default user (orders food)
- `'admin'` - Global admin (manage all orders/restaurants/menu items)
- `'restaurant'` - Restaurant owner (manage own restaurant + menu)

## 📊 File Naming Conventions

- Pages: PascalCase, one resource per folder → `/pages/Restaurants/Detail.vue`
- Components: PascalCase → `MyComponent.vue`
- Stores: camelCase export → `const useAuthStore = defineStore('auth', ...)`
- Services: camelCase object → `export const menuService = { ... }`
- Routes: kebab-case paths → `/admin/menu-items`, `/menu-items/:id/edit`

## 🔗 Critical Integration Points

### Image Uploads
Forms with file uploads use `FormData`:
```javascript
const formData = new FormData()
formData.append('field', value)
formData.append('image', file)  // From file input
await menuService.createMenuItem(formData)
```
`apiClient` detects FormData and removes forced JSON header for proper multipart encoding.

### Filtering & Search
List pages pass query params through `menuService.getMenuItems({ params })`
Frontend filters with `.filter(item => item.name.includes(query))`

### Admin Pages
Nested under `/admin/` route prefix; all require `requiresAdmin: true` guard
Examples: `/admin/menu-items`, `/admin/restaurants`, `/admin/orders`

## ⚠️ Common Pitfalls

1. **Don't call services directly in components** - use stores instead for consistency
2. **FormData for uploads** - plain JSON fails for file fields; use FormData
3. **Computed property lookups** - use `computed(() => store.value)` not direct refs
4. **Store imports** - import store at top of script, call in methods/onMounted, not at setup level
5. **Route params** - use `route.params.id` for URL segments, `route.query.key` for ?query=value
6. **Error handling** - all API calls wrapped in try/catch with `alert()` fallback message

## 📝 Recent Implementation Examples

- Menu Items management: Lists items in table (`/pages/Admin/MenuItems.vue`), create/edit form with image upload (`/pages/Admin/MenuItems/Edit.vue`)
- Restaurant detail: Shows menu + favorite button, admin "Add Menu Item" button pre-fills restaurant (`/pages/Restaurants/Detail.vue`)
- Forms with image: File input → preview with `FileReader` → append to FormData on submit

---

**Last Updated**: February 7, 2026 | **Stack**: Laravel 12, Vue 3, Vite, Pinia, Tailwind, Stripe, Axios, Sanctum

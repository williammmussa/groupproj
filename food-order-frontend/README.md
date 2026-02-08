# Food Order Frontend - Vue.js Application

A modern, responsive food ordering application built with Vue 3, Vite, Pinia, and Tailwind CSS.

## Features

### 🔐 Authentication
- User registration and login with Sanctum tokens
- Session management and token persistence
- Protected routes based on user roles
- Auto-logout on authentication failure

### 🏪 Restaurant Management
- Browse all available restaurants
- Search and filter restaurants
- View detailed restaurant information
- Add restaurants to favorites
- Restaurant owner management

### 🍕 Menu & Ordering
- Browse menu items by restaurant
- View item details and prices
- Add items to shopping cart
- Manage cart (update quantity, remove items)
- Save favorite dishes

### 🛒 Shopping Cart
- Add items from multiple restaurants
- Update item quantities
- View order summary with tax calculation
- Proceed to checkout

### 💳 Checkout & Delivery
- Select delivery address
- Add new delivery addresses
- Choose payment method (Card, PayPal, Cash)
- Add special instructions
- Order confirmation

### 📦 Order Management
- View order history
- Track order status in real-time
- View detailed order information
- Order timeline visualization

### ❤️ Favorites
- Save favorite restaurants
- Save favorite dishes
- Quick access to favorites
- Toggle favorites with one click

### 👤 User Profile
- View account information
- See order statistics
- Access quick navigation
- Role-based features

### 📊 Admin Dashboard
- View all orders with status updates
- Manage order statuses
- Manage restaurants
- Create new restaurants
- Monitor business metrics

## Project Structure

```
src/
├── assets/           # Static assets and global CSS
├── components/       # Reusable Vue components
├── layouts/          # Layout components (AppLayout, AuthLayout)
├── pages/            # Page components
│   ├── Auth/         # Authentication pages
│   ├── Restaurants/  # Restaurant pages
│   ├── Orders/       # Order pages
│   ├── Addresses/    # Address management
│   └── Admin/        # Admin panel
├── router/           # Vue Router configuration
├── services/         # API services
│   ├── api.js        # All API endpoints
│   └── apiClient.js  # Axios client configuration
├── stores/           # Pinia state management
│   ├── auth.js       # Authentication state
│   ├── cart.js       # Shopping cart state
│   ├── restaurant.js # Restaurant state
│   ├── order.js      # Order state
│   ├── favorite.js   # Favorites state
│   └── admin.js      # Admin state
├── App.vue           # Root component
└── main.js           # Application entry point
```

## Installation & Setup

### Prerequisites
- Node.js 18.20+
- npm 10.8+
- A running Laravel API server (see backend setup)

### Step 1: Install Dependencies
```bash
cd /Users/william/Code/claude/food-order-frontend
npm install
```

### Step 2: Configure Environment
Create a `.env` file based on `.env.example`:
```bash
cp .env.example .env
```

Configure your API endpoint:
```env
VITE_API_URL=http://localhost:8000/api
```

### Step 3: Start Development Server
```bash
npm run dev
```

The application will be available at `http://localhost:5173`

## Development

### Build for Production
```bash
npm run build
```

### Preview Production Build
```bash
npm run preview
```

### Code Quality
```bash
npm run lint
```

## API Integration

The frontend communicates with the Laravel backend via REST API with Bearer token authentication (Sanctum).

### Available Endpoints

#### Authentication
- `POST /auth/register` - User registration
- `POST /auth/login` - User login
- `GET /auth/user` - Get current user
- `POST /auth/logout` - User logout

#### Restaurants
- `GET /restaurants` - List all restaurants
- `GET /restaurants/{id}` - Get restaurant details
- `POST /restaurants` - Create restaurant (admin)
- `PUT /restaurants/{id}` - Update restaurant (admin)
- `DELETE /restaurants/{id}` - Delete restaurant (admin)

#### Menu Items
- `GET /menu-items` - List all menu items
- `GET /menu-items/{id}` - Get menu item details
- `POST /menu-items` - Create menu item (admin)
- `PUT /menu-items/{id}` - Update menu item (admin)
- `DELETE /menu-items/{id}` - Delete menu item (admin)

#### Cart
- `GET /cart` - Get user's cart
- `POST /cart/add` - Add item to cart
- `POST /cart/items/{id}` - Update cart item
- `DELETE /cart/items/{id}` - Remove from cart
- `DELETE /cart/clear` - Clear entire cart

#### Orders
- `GET /orders` - List user's orders
- `POST /orders` - Create new order
- `GET /orders/{id}` - Get order details

#### Addresses
- `GET /addresses` - List user's addresses
- `POST /addresses` - Create address
- `PUT /addresses/{id}` - Update address
- `DELETE /addresses/{id}` - Delete address

#### Favorites
- `POST /favorites/restaurants/{id}` - Toggle restaurant favorite
- `POST /favorites/dishes/{id}` - Toggle dish favorite
- `GET /favorites/restaurants` - Get favorite restaurants
- `GET /favorites/dishes` - Get favorite dishes

#### Payments
- `POST /payments/process` - Process payment
- `GET /payments/{orderId}` - Get payment status

#### Admin
- `GET /admin/orders` - Get all orders
- `PUT /admin/orders/{id}/status` - Update order status
- `GET /admin/orders/restaurant/{id}` - Get restaurant orders

## State Management (Pinia)

### Auth Store
- User authentication state
- Token management
- User roles and permissions

### Cart Store
- Shopping cart items
- Cart totals and calculations
- Cart operations

### Restaurant Store
- Available restaurants
- Current restaurant details
- Menu items

### Order Store
- User orders history
- Current order
- Delivery addresses

### Favorite Store
- Favorite restaurants
- Favorite dishes
- Favorite toggles

### Admin Store
- All orders (admin view)
- Restaurant orders
- Order status management

## Authentication Flow

1. User enters credentials on login page
2. Frontend sends credentials to `/auth/login`
3. Backend returns token and user data
4. Token is stored in localStorage
5. Token is added to all subsequent API requests
6. On app load, frontend attempts to restore session using stored token
7. If token is invalid or expired, user is redirected to login

## Styling

The application uses:
- **Tailwind CSS** for utility-first styling
- **Custom CSS** in `src/assets/main.css` for additional styles
- **Responsive Design** with mobile-first approach

### Color Scheme
- **Primary**: Amber (#f59e0b)
- **Secondary**: Gray shades
- **Success**: Green (#22c55e)
- **Error**: Red (#ef4444)
- **Warning**: Yellow/Amber

## Component Architecture

### Layouts
- **AppLayout.vue** - Main authenticated layout with navigation
- **AuthLayout.vue** - Centered layout for login/register

### Pages Organization
- Each feature has its own directory
- Components are organized by functionality
- Shared components in `src/components/`

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)

## Troubleshooting

### API Connection Issues
- Verify Laravel server is running on `http://localhost:8000`
- Check `.env` file for correct API URL
- Ensure CORS is enabled on backend

### Authentication Issues
- Clear browser localStorage: `localStorage.clear()`
- Verify token format and expiration
- Check browser console for API errors

### Style Issues
- Ensure Tailwind CSS is loaded
- Clear browser cache
- Run `npm install` to reinstall dependencies

## Future Enhancements

- [ ] Order tracking with real-time notifications
- [ ] Payment gateway integration (Stripe, PayPal)
- [ ] Restaurant ratings and reviews
- [ ] Advanced filters and sorting
- [ ] Multi-language support
- [ ] Dark mode
- [ ] Progressive Web App (PWA) features
- [ ] Social login (Google, Facebook)

## Contributing

1. Create a feature branch
2. Make your changes
3. Test thoroughly
4. Submit a pull request

## License

MIT License - See LICENSE file for details

## Support

For issues, questions, or suggestions, please open an issue in the repository.

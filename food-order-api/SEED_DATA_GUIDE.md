# Seed Data Guide

## Overview
The application includes comprehensive seed data for testing all features. Data was generated using Laravel seeders and includes realistic test data across all models.

## Database Statistics
After seeding, the database contains:
- **Users**: 10 total
  - 1 Admin user
  - 5 Regular customers
  - 4 Restaurant owners
- **Restaurants**: 5 restaurants with various cuisines
- **Menu Items**: 27 items across all restaurants (5-7 items per restaurant)
- **Orders**: 5 sample orders with various statuses
- **Addresses**: 8 delivery addresses
- **Cart Items**: 3 sample shopping carts with items
- **Favorite Restaurants**: 7 user favorites
- **Favorite Dishes**: 8 favorite menu items
- **Payments**: Payment records for all orders

## User Accounts

### Admin User
```
Email: admin@foodorder.com
Password: password123
Role: admin
```

### Regular Customers
| Name | Email | Phone | Role |
|------|-------|-------|------|
| John Doe | john@example.com | 5551234567 | user |
| Jane Smith | jane@example.com | 5552345678 | user |
| Robert Johnson | robert@example.com | 5553456789 | user |
| Sarah Williams | sarah@example.com | 5554567890 | user |
| Michael Brown | michael@example.com | 5555678901 | user |

All customer passwords are `password123`.

### Restaurant Owners
| Restaurant Name | Email | Owner Name | User ID |
|-----------------|-------|-----------|---------|
| Pizza Palace | pizzapalace@example.com | Pizza Palace Owner | 6 |
| Burger Barn | burgerbarn@example.com | Burger Barn Owner | 7 |
| Sushi Symphony | sushisymphony@example.com | Sushi Symphony Owner | 8 |
| Taco Fiesta | tacofiesta@example.com | Taco Fiesta Owner | 9 |

All restaurant owner passwords are `password123`.

## Restaurants & Menus

### 1. Pizza Palace
**Cuisine**: Italian  
**Owner**: User ID 6  
**Menu Items**:
- Margherita Pizza - $12.99
- Pepperoni Pizza - $14.99
- Vegetarian Pizza - $13.99
- Garlic Bread - $4.99
- Caesar Salad - $9.99

### 2. Burger Barn
**Cuisine**: American  
**Owner**: User ID 7  
**Menu Items**:
- Classic Burger - $9.99
- Double Deluxe Burger - $14.99
- Veggie Burger - $10.99
- French Fries - $3.99
- Onion Rings - $4.99
- Milkshake - $5.99

### 3. Sushi Symphony
**Cuisine**: Japanese  
**Owner**: User ID 8  
**Menu Items**:
- California Roll - $8.99
- Spicy Tuna Roll - $10.99
- Dragon Roll - $12.99
- Nigiri Set - $15.99
- Miso Soup - $3.99

### 4. Taco Fiesta
**Cuisine**: Mexican  
**Owner**: User ID 9  
**Menu Items**:
- Beef Tacos (3) - $7.99
- Chicken Tacos (3) - $7.99
- Fish Tacos (3) - $8.99
- Burrito Supreme - $9.99
- Guacamole & Chips - $5.99
- Horchata - $3.99

### 5. Thai Orchid
**Cuisine**: Thai  
**Owner**: User ID 6 (same as Pizza Palace owner - multiple restaurants)  
**Menu Items**:
- Pad Thai - $11.99
- Green Curry - $12.99
- Tom Yum Soup - $10.99
- Spring Rolls - $5.99
- Sticky Rice with Mango - $6.99

## Sample Orders

### Order 1 (Delivered)
- **User**: John Doe (User ID 2)
- **Restaurant**: Pizza Palace
- **Items**: 2x Margherita Pizza, 1x Garlic Bread
- **Status**: Delivered (5 days ago)
- **Total**: $31.29

### Order 2 (Delivered)
- **User**: Jane Smith (User ID 3)
- **Restaurant**: Burger Barn
- **Items**: 1x Double Deluxe Burger, 2x Milkshake
- **Status**: Delivered (3 days ago)
- **Total**: $47.68

### Order 3 (Preparing)
- **User**: Robert Johnson (User ID 4)
- **Restaurant**: Sushi Symphony
- **Items**: 1x Dragon Roll
- **Status**: Preparing (in-progress)
- **Total**: $17.27

### Order 4 (Confirmed)
- **User**: John Doe (User ID 2)
- **Restaurant**: Taco Fiesta
- **Items**: 3x Beef Tacos, 1x Guacamole & Chips
- **Status**: Confirmed (pending)
- **Total**: $29.13

### Order 5 (Out for Delivery)
- **User**: Sarah Williams (User ID 5)
- **Restaurant**: Thai Orchid
- **Items**: Mixed items from Thai Orchid
- **Status**: Out for Delivery
- **Total**: $28.06

## Delivery Addresses

### John Doe's Addresses
- **Home** (default): 123 Oak Street, Springfield, IL 62701
- **Work**: 456 Business Plaza, Springfield, IL 62702

### Jane Smith's Addresses
- **Home** (default): 789 Maple Avenue, Chicago, IL 60601
- **Gym**: 321 Fitness Lane, Chicago, IL 60602

### Robert Johnson's Address
- **Home** (default): 555 Pine Road, Peoria, IL 61602

### Sarah Williams' Addresses
- **Home** (default): 888 Elm Street, Bloomington, IL 61701
- **Apartment**: 999 Cedar Circle, Bloomington, IL 61702

### Michael Brown's Address
- **Home** (default): 222 Birch Boulevard, Champaign, IL 61820

## User Favorites

### Favorite Restaurants
- John Doe: Pizza Palace, Taco Fiesta
- Jane Smith: Burger Barn, Sushi Symphony
- Robert Johnson: Thai Orchid
- Sarah Williams: Pizza Palace, Burger Barn

### Favorite Dishes
- John Doe: Margherita Pizza, Pepperoni Pizza
- Jane Smith: Double Deluxe Burger, Milkshake
- Robert Johnson: Dragon Roll, Nigiri Set
- Sarah Williams: Beef Tacos, Pad Thai

## Shopping Carts

### Cart 1
- **User**: John Doe
- **Restaurant**: Pizza Palace
- **Items**: 2x Margherita Pizza (with "Extra basil" special instructions), 1x Garlic Bread

### Cart 2
- **User**: Jane Smith
- **Restaurant**: Burger Barn
- **Items**: 1x Double Deluxe Burger (with "No onions"), 2x Milkshake (Chocolate flavor)

### Cart 3
- **User**: Robert Johnson
- **Restaurant**: Sushi Symphony
- **Items**: 1x Dragon Roll

## Testing the Data

### View All Users
```bash
sqlite3 database/database.sqlite "SELECT id, name, email, role FROM users;"
```

### View All Restaurants
```bash
sqlite3 database/database.sqlite "SELECT id, name, cuisine_type, is_active FROM restaurants;"
```

### View Menu Items for a Restaurant
```bash
sqlite3 database/database.sqlite "SELECT name, price, category FROM menu_items WHERE restaurant_id = 1;"
```

### View Orders with Status
```bash
sqlite3 database/database.sqlite "SELECT id, user_id, restaurant_id, status, total FROM orders;"
```

### View Favorite Restaurants for a User
```bash
sqlite3 database/database.sqlite "SELECT restaurant_id FROM favorite_restaurants WHERE user_id = 2;"
```

## Seeding Process

### Fresh Seed (Overwrites Existing Data)
```bash
php artisan migrate:fresh --seed --force
```

### Seed Without Migrating
```bash
php artisan db:seed --force
```

### Seed Specific Seeder
```bash
php artisan db:seed --class=UserSeeder --force
```

## Seed Data Files

All seeders are located in `database/seeders/`:
- `DatabaseSeeder.php` - Main orchestrator that calls all seeders
- `UserSeeder.php` - Creates admin, regular users, and restaurant owners
- `RestaurantSeeder.php` - Creates 5 restaurants with different cuisines
- `MenuItemSeeder.php` - Creates menu items for each restaurant
- `AddressSeeder.php` - Creates delivery addresses for users
- `CartSeeder.php` - Creates sample shopping carts with items
- `OrderSeeder.php` - Creates sample orders with various statuses
- `FavoriteSeeder.php` - Creates favorite restaurant and dish relationships

## Next Steps

1. **Start Laravel Server**: `php artisan serve` (runs on http://localhost:8000)
2. **Test API Endpoints**: Use the seed data with your API
3. **Frontend Testing**: Use the seed users to test the Vue.js frontend
4. **Admin Dashboard**: Log in as admin@foodorder.com to test admin features

## Notes

- All passwords for test accounts are: `password123`
- Timestamps for orders are relative to the seeding time
- Menu item prices and descriptions are realistic for testing pagination and filtering
- Order statuses cover the complete lifecycle: pending → confirmed → preparing → out_for_delivery → delivered
- Image URLs point to sample images from Unsplash for demonstration purposes

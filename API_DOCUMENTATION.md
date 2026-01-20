# E-commerce Backend API Documentation

## Overview

This Laravel-based backend API provides endpoints for banners, product catalog, cart management, and order placement for a mobile e-commerce application.

## Setup Instructions

### 1. Install Dependencies

```bash
composer install
```

### 2. Configure Environment

Copy `.env.example` to `.env` and configure your database settings:

```bash
cp .env.example .env
php artisan key:generate
```

Update your `.env` file with database credentials.

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Seed Sample Data

```bash
php artisan db:seed
```

This will create:
- 3 sample banners
- 8 sample products
- 1 test user (email: `test@example.com`)

### 5. Install Laravel Sanctum (for API Authentication)

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

Update `config/sanctum.php` if needed, and ensure your `User` model uses `HasApiTokens` trait.

## Authentication

All API endpoints are protected with `auth:sanctum` except:
- `POST /api/register`
- `POST /api/login`

Use the issued token in the header:
```
Authorization: Bearer {token}
```

### Auth endpoints

**POST `/api/register`**
```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "secret123"
}
```
Returns user info + `token`.

**POST `/api/login`**
```json
{
  "email": "test@example.com",
  "password": "password"
}
```
Returns user info + `token`. Seeded test user credentials: `test@example.com` / `password`.

**POST `/api/logout`** (requires auth)
Revokes the current token. Call this when the user logs out from the app.

## API Endpoints

### Base URL

All endpoints are prefixed with `/api`

### 1. Banners

#### GET `/api/banners`

Get all active banners for the home screen carousel.

**Response:**
```json
[
  {
    "id": 1,
    "image_url": "https://via.placeholder.com/800x300/FF6B6B/FFFFFF?text=Summer+Sale",
    "title": "Summer Sale"
  },
  {
    "id": 2,
    "image_url": "https://via.placeholder.com/800x300/4ECDC4/FFFFFF?text=New+Arrivals",
    "title": "New Arrivals"
  }
]
```

---

### 2. Products

#### GET `/api/products`

Get paginated list of products.

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 15)

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Milk 1L",
      "variant_text": "1 Liter",
      "image_url": "https://via.placeholder.com/300x300/FFE66D/000000?text=Milk+1L",
      "mrp_price": 30.0,
      "selling_price": 25.0
    }
  ],
  "current_page": 1,
  "per_page": 15,
  "total": 8
}
```

#### GET `/api/products/{id}`

Get single product details.

**Response:**
```json
{
  "id": 1,
  "name": "Milk 1L",
  "description": "Fresh whole milk",
  "variant_text": "1 Liter",
  "image_url": "https://via.placeholder.com/300x300/FFE66D/000000?text=Milk+1L",
  "mrp_price": 30.0,
  "selling_price": 25.0,
  "stock": 100
}
```

---

### 3. Cart Management

#### GET `/api/cart`

Get current user's cart with items and price summary.

**Response:**
```json
{
  "items": [
    {
      "id": 1,
      "product_id": 1,
      "name": "Milk 1L",
      "image_url": "https://via.placeholder.com/300x300/FFE66D/000000?text=Milk+1L",
      "mrp_price": 30.0,
      "selling_price": 25.0,
      "quantity": 2,
      "line_total": 50.0
    }
  ],
  "price_summary": {
    "items_total": 50.0,
    "delivery_charge": 20.0,
    "payable": 70.0
  }
}
```

#### POST `/api/cart`

Add or update item in cart.

**Request Body:**
```json
{
  "product_id": 1,
  "quantity": 2
}
```

**Response:** Same as `GET /api/cart` (updated cart)

**Notes:**
- If `quantity` is 0, the item will be removed from cart
- If product already exists in cart, quantity will be updated
- Validates stock availability

#### DELETE `/api/cart/items/{cartItemId}`

Remove a specific item from cart.

**Response:** Same as `GET /api/cart` (updated cart)

---

### 4. Orders

#### POST `/api/orders`

Place an order from the current cart.

**Request Body:**
```json
{
  "address_line1": "House 12",
  "address_line2": "Main street",
  "address_line3": "City, Pincode"
}
```

**Response:**
```json
{
  "order_id": 1,
  "status": "pending",
  "price_summary": {
    "items_total": 50.0,
    "delivery_charge": 20.0,
    "payable": 70.0
  }
}
```

**Error Responses:**
- `400` - Cart is empty
- `400` - Insufficient stock or product unavailable

**Notes:**
- Creates order and order items
- Reduces product stock
- Clears the cart after successful order placement
- All operations are wrapped in a database transaction

#### GET `/api/orders/{id}`

Get order details.

**Response:**
```json
{
  "id": 1,
  "status": "pending",
  "address": {
    "line1": "House 12",
    "line2": "Main street",
    "line3": "City, Pincode"
  },
  "items": [
    {
      "id": 1,
      "product_id": 1,
      "name": "Milk 1L",
      "image_url": "https://via.placeholder.com/300x300/FFE66D/000000?text=Milk+1L",
      "quantity": 2,
      "price": 25.0,
      "line_total": 50.0
    }
  ],
  "price_summary": {
    "items_total": 50.0,
    "delivery_charge": 20.0,
    "payable": 70.0
  },
  "created_at": "2024-01-01T12:00:00.000000Z"
}
```

---

## Complete Flow Example

### 0. Authenticate
1. **Login** (or register):
   ```
   POST /api/login
   {
     "email": "test@example.com",
     "password": "password"
   }
   ```
   Use returned `token` as `Authorization: Bearer {token}` for all requests below.

### 1. Home Screen Flow

1. **Get Banners:**
   ```
   GET /api/banners
   ```

2. **Get Products:**
   ```
   GET /api/products?per_page=10
   ```

### 2. Add to Cart Flow

1. **Add Product to Cart:**
   ```
   POST /api/cart
   {
     "product_id": 1,
     "quantity": 2
   }
   ```

2. **Get Updated Cart Summary:**
   ```
   GET /api/cart
   ```
   (This is also returned automatically from POST /api/cart)

### 3. Checkout Flow

1. **View Cart Items:**
   ```
   GET /api/cart
   ```
   Shows all items with price summary (items_total, delivery_charge, payable)

2. **Place Order:**
   ```
   POST /api/orders
   {
     "address_line1": "123 Main Street",
     "address_line2": "Apt 4B",
     "address_line3": "New York, NY 10001"
   }
   ```

3. **View Order Confirmation:**
   ```
   GET /api/orders/1
   ```

---

## Error Handling

All endpoints return standard HTTP status codes:

- `200` - Success
- `201` - Created (for POST /api/orders)
- `400` - Bad Request (validation errors, empty cart, insufficient stock)
- `403` - Forbidden (unauthorized access)
- `404` - Not Found (resource doesn't exist)
- `422` - Unprocessable Entity (validation errors)

Error response format:
```json
{
  "message": "Error message here",
  "errors": {
    "field_name": ["Validation error message"]
  }
}
```

---

## Database Schema

### Tables

- `banners` - Banner images for home screen
- `products` - Product catalog
- `carts` - User shopping carts (one per user)
- `cart_items` - Items in each cart
- `orders` - Placed orders
- `order_items` - Items in each order

### Relationships

- User hasOne Cart
- User hasMany Orders
- Cart belongsTo User
- Cart hasMany CartItems
- CartItem belongsTo Cart and Product
- Order belongsTo User
- Order hasMany OrderItems
- OrderItem belongsTo Order and Product
- Product hasMany CartItems and OrderItems

---

## Testing the API

You can test the API using tools like:
- Postman
- cURL
- Insomnia
- Any HTTP client

### Example cURL Commands

**Get Banners:**
```bash
curl -X GET http://localhost:8000/api/banners \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Add to Cart:**
```bash
curl -X POST http://localhost:8000/api/cart \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"product_id": 1, "quantity": 2}'
```

**Place Order:**
```bash
curl -X POST http://localhost:8000/api/orders \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "address_line1": "123 Main St",
    "address_line2": "Apt 4B",
    "address_line3": "New York, NY 10001"
  }'
```

---

## Notes

- Delivery charge is fixed at ₹20.00 (can be configured in `CartController` and `OrderController`)
- All prices are stored as decimals with 2 decimal places
- Stock is automatically decremented when an order is placed
- Cart is cleared after successful order placement
- All order operations are wrapped in database transactions for data integrity

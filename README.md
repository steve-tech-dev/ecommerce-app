# E-Commerce Backend API

A modern Laravel-based e-commerce backend application with RESTful API endpoints, user authentication, product management, shopping cart, and order processing.

## Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [Database Setup](#database-setup)
- [API Documentation](#api-documentation)
- [Testing](#testing)
- [Project Structure](#project-structure)

## Features

- **User Authentication**: Secure user registration and login using Sanctum
- **Product Management**: Browse, filter, and search products
- **Shopping Cart**: Add, update, and remove items from cart
- **Order Processing**: Place and manage orders
- **Banner Management**: Promotional banners for homepage
- **Role-Based Access Control**: User policies and authorization
- **RESTful API**: Clean API endpoints following REST conventions
- **Database Migrations**: Version-controlled database schema

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js 18+ (for frontend dependencies)
- Laravel 11.x
- MySQL/PostgreSQL database
- Git

## Installation

1. **Clone the Repository**
   ```bash
   cd c:\php-laravel\ecommerce-app
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript Dependencies**
   ```bash
   npm install
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Copy Environment File**
   ```bash
   cp .env.example .env
   ```

## Configuration

1. **Environment Variables**
   
   Update `.env` file with your database and application settings:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ecommerce
   DB_USERNAME=root
   DB_PASSWORD=
   ```

2. **Storage Linking**
   
   Link the public storage directory:
   ```bash
   php artisan storage:link
   ```

## Running the Application

1. **Run Database Migrations**
   ```bash
   php artisan migrate
   ```

2. **Seed the Database (Optional)**
   ```bash
   php artisan db:seed
   ```

3. **Start Laravel Development Server**
   ```bash
   php artisan serve
   ```

   The application will be available at `http://127.0.0.1:8000`

4. **Compile Frontend Assets (Optional)**
   ```bash
   npm run dev
   ```

## Database Setup

The application uses the following tables:

- **users** - User accounts and authentication
- **products** - Product catalog
- **banners** - Promotional banners
- **carts** - User shopping carts
- **cart_items** - Items in shopping carts
- **orders** - Customer orders
- **order_items** - Items in orders

All database migrations are located in `database/migrations/` directory.

## API Documentation

See [API_DOCUMENTATION.md](API_DOCUMENTATION.md) for detailed API endpoints, request/response examples, and authentication details.

### Quick API Reference

- **Authentication**: Sanctum-based token authentication
- **Base URL**: `http://localhost:8000/api`
- **Content-Type**: `application/json`

## Testing

Run the test suite:

```bash
php artisan test
```

Run tests with coverage:

```bash
php artisan test --coverage
```

Test files are located in the `tests/` directory with Feature and Unit test categories.

## Project Structure

```
app/
├── Console/          # Artisan commands
├── Enums/           # Enumeration classes
├── Exceptions/      # Custom exceptions
├── Http/
│   ├── Controllers/ # API controllers
│   ├── Requests/    # Form request validations
│   └── Resources/   # API resource transformations
├── Models/          # Eloquent models
├── Policies/        # Authorization policies
├── Providers/       # Service providers
└── Services/        # Business logic services

database/
├── migrations/      # Database schema migrations
├── seeders/         # Database seeders
└── factories/       # Model factories for testing

routes/
├── api.php         # API routes
├── web.php         # Web routes
└── console.php     # Console commands

config/
└── *.php           # Application configuration files

tests/
├── Feature/        # Feature tests
└── Unit/           # Unit tests
```

## Key Models

- **User** - Application users
- **Product** - Product catalog items
- **Cart** - Shopping cart per user
- **CartItem** - Individual items in a cart
- **Order** - Customer orders
- **OrderItem** - Items within an order
- **Banner** - Promotional banners

## Services

- **CartPricingService** - Handles cart pricing calculations and totals

## Enums

- **OrderStatus** - Defines order statuses (pending, completed, cancelled, etc.)

## Error Handling

Custom exceptions handle specific error cases:

- `EmptyCartException` - Cart is empty
- `InsufficientStockException` - Product out of stock
- `NegativeStockException` - Invalid stock operations
- `ProductUnavailableException` - Product not available

## Contributing

1. Create a feature branch (`git checkout -b feature/amazing-feature`)
2. Commit your changes (`git commit -m 'Add amazing feature'`)
3. Push to the branch (`git push origin feature/amazing-feature`)
4. Open a Pull Request

## License

This project is licensed under the MIT License.

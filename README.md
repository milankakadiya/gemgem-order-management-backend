# GEMGEM Order Management System - Backend

A RESTful API for managing jewelry orders, built with Laravel 11.
Provides endpoints to create, list, and update orders with validation and clear JSON responses.

---

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL

---

## Installation and Setup

1. Clone the repository and navigate to the backend folder:

- git clone <your-repo-url>
- cd backend

2. Install PHP dependencies:

- composer install

3. Configure environment variables:

- cp .env.example .env

- For MySQL, update `.env` with your DB credentials.

4. Generate application key:

- php artisan key:generate

5. Run migrations and seed database:

- php artisan migrate --seed

6. Start the development server:

- php artisan serve

Your API will be available at [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## API Endpoints

All endpoints are prefixed with `/api/v1`.

### 1. Health Check
- **GET** `/api/health`
- Returns the health status of the API.

---

### 2. Orders

#### a) List All Orders
- **GET** `/api/v1/orders`
- Returns all orders in JSON format.

**Response:**

{
  "success": true,
  "data": [
    {
      "id": 1,
      "customer_name": "Jane Doe",
      "item_name": "Diamond Ring",
      "price": "2999.99",
      "status": "pending",
      "created_at": "2025-08-20T10:00:00.000000Z",
      "updated_at": "2025-08-20T10:00:00.000000Z"
    }
  ],
  "message": "Orders retrieved successfully"
}


---

#### b) Create an Order
- **POST** `/api/v1/orders`
- **Body Parameters:**
  - `customer_name` (string, required)
  - `item_name` (string, required)
  - `price` (decimal, required, min 0.01)
  - `status` (string, optional; defaults to `pending`; values: `pending`, `paid`, `cancelled`)

**Example Request:**

{
  "customer_name": "John Smith",
  "item_name": "Pearl Necklace",
  "price": 899.50
}

**Response:**

{
  "success": true,
  "data": {
    "id": 2,
    "customer_name": "John Smith",
    "item_name": "Pearl Necklace",
    "price": "899.50",
    "status": "pending",
    "created_at": "2025-08-20T10:05:00.000000Z",
    "updated_at": "2025-08-20T10:05:00.000000Z"
  },
  "message": "Order created successfully"
}

**Validation Errors:**
- Status: `422 Unprocessable Entity`
- Example:

{
  "success": false,
  "errors": {
  "customer_name": ["The customer name field is required."],
  "price": ["The price must be at least 0.01."]
  },
  "message": "Validation failed"
}

---

#### c) Update Order Status
- **PATCH** `/api/v1/orders/{id}`
- **Body Parameters:**
  - `status` (string, required; values: `paid` or `cancelled`)
- Only orders with status `pending` can be updated.

**Example Request:**

{
  "status": "paid"
}

**Response:**

{
  "success": true,
  "data": {
    "id": 2,
    "customer_name": "John Smith",
    "item_name": "Pearl Necklace",
    "price": "899.50",
    "status": "paid",
    "created_at": "2025-08-20T10:05:00.000000Z",
    "updated_at": "2025-08-20T10:10:00.000000Z"
  },
  "message": "Order status updated successfully"
}

**Errors:**

- If order not found:
  Status `404 Not Found`

{
  "success": false,
  "message": "Order not found"
}

- If status is invalid or not allowed:
Status `422 Unprocessable Entity` or `400 Bad Request`

{
  "success": false,
  "message": "Cannot update order that is already paid"
}

---

### 3. Optional: Order Statistics Endpoint

- **GET** `/api/v1/orders-stats`
- Returns aggregate order statistics.

**Response:**
{
  "success": true,
  "data": {
    "total_orders": 10,
    "pending_orders": 3,
    "paid_orders": 5,
    "cancelled_orders": 2,
    "total_revenue": 15000.00,
    "average_order_value": 3000.00
  },
  "message": "Statistics retrieved successfully"
}

---

## Testing

Run tests with:

php artisan test

---

## Environment Variables (.env)

Ensure your `.env` contains database connection details, e.g.:

for MySQL

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gemgem_orders
DB_USERNAME=root
DB_PASSWORD=
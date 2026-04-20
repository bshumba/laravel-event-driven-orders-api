# API Documentation

## Base URL

`/api`

## Authentication

- Type: Bearer Token
- System: Laravel Sanctum
- Protected routes require: `auth:sanctum`
- Some read endpoints may remain public depending on your choice

---

# Standard Success Response

```json
{
  "success": true,
  "message": "Operation completed successfully",
  "data": {}
}
```

# Standard Validation Error Response

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "field_name": [
      "The field_name field is required."
    ]
  }
}
```

# Standard Not Found Response

```json
{
  "success": false,
  "message": "Resource not found",
  "data": null
}
```

# Standard Server Error Response

```json
{
  "success": false,
  "message": "Something went wrong",
  "data": null
}
```

---

# Enums Used

## Order Status
- `pending`
- `paid`
- `cancelled`

## Payment Status
- `pending`
- `success`
- `failed`

---

# Auth

## Register

**POST** `/api/register`

### Request Fields

| Field | Type | Required | Rules |
|---|---|---:|---|
| name | string | yes | max:255 |
| email | string | yes | email, unique:users,email |
| password | string | yes | min:8, confirmed |

### Request Example

```json
{
  "name": "Brian Moyo",
  "email": "brian@example.com",
  "password": "Password123",
  "password_confirmation": "Password123"
}
```

### Success Response (201)

```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "Brian Moyo",
      "email": "brian@example.com",
      "created_at": "2026-04-20T09:00:00.000000Z",
      "updated_at": "2026-04-20T09:00:00.000000Z"
    },
    "token": "1|example_plain_text_token"
  }
}
```

---

## Login

**POST** `/api/login`

### Request Fields

| Field | Type | Required | Rules |
|---|---|---:|---|
| email | string | yes | email |
| password | string | yes | string |

### Request Example

```json
{
  "email": "brian@example.com",
  "password": "Password123"
}
```

### Success Response (200)

```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Brian Moyo",
      "email": "brian@example.com"
    },
    "token": "2|example_plain_text_token"
  }
}
```

### Error Response (401)

```json
{
  "success": false,
  "message": "Invalid credentials",
  "data": null
}
```

---

## Logout

**POST** `/api/logout`

### Headers

```txt
Authorization: Bearer TOKEN
```

### Success Response (200)

```json
{
  "success": true,
  "message": "Logged out successfully",
  "data": null
}
```

---

# Categories

## Get All Categories

**GET** `/api/categories`

### Query Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| search | string | no | Search by category name |
| is_active | boolean | no | Filter by active status |
| per_page | integer | no | Items per page, default 15 |

### Success Response (200)

```json
{
  "success": true,
  "message": "Categories retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "Electronics",
      "slug": "electronics",
      "description": "Electronic products",
      "is_active": true,
      "created_at": "2026-04-20T09:00:00.000000Z",
      "updated_at": "2026-04-20T09:00:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/categories?page=1",
    "last": "http://localhost:8000/api/categories?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "path": "http://localhost:8000/api/categories",
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

---

## Get Single Category

**GET** `/api/categories/{id}`

### Path Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| id | integer | yes | Category ID |

### Success Response (200)

```json
{
  "success": true,
  "message": "Category retrieved successfully",
  "data": {
    "id": 1,
    "name": "Electronics",
    "slug": "electronics",
    "description": "Electronic products",
    "is_active": true,
    "created_at": "2026-04-20T09:00:00.000000Z",
    "updated_at": "2026-04-20T09:00:00.000000Z"
  }
}
```

### Not Found Response (404)

```json
{
  "success": false,
  "message": "Category not found",
  "data": null
}
```

---

# Products

## Get All Products

**GET** `/api/products`

### Query Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| search | string | no | Search by product name |
| category_id | integer | no | Filter by category |
| is_active | boolean | no | Filter by active products |
| min_price | numeric | no | Minimum product price |
| max_price | numeric | no | Maximum product price |
| per_page | integer | no | Items per page, default 15 |

### Success Response (200)

```json
{
  "success": true,
  "message": "Products retrieved successfully",
  "data": [
    {
      "id": 1,
      "category": {
        "id": 1,
        "name": "Electronics",
        "slug": "electronics"
      },
      "name": "Wireless Mouse",
      "slug": "wireless-mouse",
      "description": "Rechargeable wireless mouse",
      "price": "25.00",
      "stock": 48,
      "is_active": true,
      "created_at": "2026-04-20T09:00:00.000000Z",
      "updated_at": "2026-04-20T09:00:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/products?page=1",
    "last": "http://localhost:8000/api/products?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "path": "http://localhost:8000/api/products",
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

---

## Get Single Product

**GET** `/api/products/{id}`

### Path Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| id | integer | yes | Product ID |

### Success Response (200)

```json
{
  "success": true,
  "message": "Product retrieved successfully",
  "data": {
    "id": 1,
    "category": {
      "id": 1,
      "name": "Electronics",
      "slug": "electronics"
    },
    "name": "Wireless Mouse",
    "slug": "wireless-mouse",
    "description": "Rechargeable wireless mouse",
    "price": "25.00",
    "stock": 48,
    "is_active": true,
    "created_at": "2026-04-20T09:00:00.000000Z",
    "updated_at": "2026-04-20T09:00:00.000000Z"
  }
}
```

### Not Found Response (404)

```json
{
  "success": false,
  "message": "Product not found",
  "data": null
}
```

---

# Orders

## Create Order

**POST** `/api/orders`

### Headers

```txt
Authorization: Bearer TOKEN
```

### Request Fields

| Field | Type | Required | Rules |
|---|---|---:|---|
| items | array | yes | min:1 |
| items.*.product_id | integer | yes | exists:products,id |
| items.*.quantity | integer | yes | min:1 |

### Request Example

```json
{
  "items": [
    {
      "product_id": 1,
      "quantity": 2
    },
    {
      "product_id": 2,
      "quantity": 1
    }
  ]
}
```

### Success Response (201)

```json
{
  "success": true,
  "message": "Order created successfully",
  "data": {
    "id": 1,
    "order_number": "ORD-20260420-0001",
    "status": "pending",
    "total_amount": "75.00",
    "user": {
      "id": 1,
      "name": "Brian Moyo",
      "email": "brian@example.com"
    },
    "items": [
      {
        "id": 1,
        "product": {
          "id": 1,
          "name": "Wireless Mouse",
          "price": "25.00"
        },
        "quantity": 2,
        "unit_price": "25.00",
        "subtotal": "50.00"
      },
      {
        "id": 2,
        "product": {
          "id": 2,
          "name": "USB Keyboard",
          "price": "25.00"
        },
        "quantity": 1,
        "unit_price": "25.00",
        "subtotal": "25.00"
      }
    ],
    "payment": {
      "id": 1,
      "reference": null,
      "amount": "75.00",
      "status": "pending",
      "paid_at": null
    },
    "created_at": "2026-04-20T09:00:00.000000Z",
    "updated_at": "2026-04-20T09:00:00.000000Z"
  }
}
```

### Validation Error Example (422)

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "items.0.product_id": [
      "The selected items.0.product_id is invalid."
    ]
  }
}
```

### Business Error Example (422)

```json
{
  "success": false,
  "message": "Insufficient stock for product Wireless Mouse",
  "data": null
}
```

---

## Get My Orders

**GET** `/api/orders`

### Headers

```txt
Authorization: Bearer TOKEN
```

### Query Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| status | string | no | Filter by order status |
| per_page | integer | no | Items per page, default 15 |

### Success Response (200)

```json
{
  "success": true,
  "message": "Orders retrieved successfully",
  "data": [
    {
      "id": 1,
      "order_number": "ORD-20260420-0001",
      "status": "pending",
      "total_amount": "75.00",
      "payment_status": "pending",
      "items_count": 2,
      "created_at": "2026-04-20T09:00:00.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/orders?page=1",
    "last": "http://localhost:8000/api/orders?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "path": "http://localhost:8000/api/orders",
    "per_page": 15,
    "to": 1,
    "total": 1
  }
}
```

---

## Get Single Order

**GET** `/api/orders/{id}`

### Headers

```txt
Authorization: Bearer TOKEN
```

### Path Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| id | integer | yes | Order ID |

### Success Response (200)

```json
{
  "success": true,
  "message": "Order retrieved successfully",
  "data": {
    "id": 1,
    "order_number": "ORD-20260420-0001",
    "status": "pending",
    "total_amount": "75.00",
    "user": {
      "id": 1,
      "name": "Brian Moyo",
      "email": "brian@example.com"
    },
    "items": [
      {
        "id": 1,
        "product": {
          "id": 1,
          "name": "Wireless Mouse",
          "price": "25.00"
        },
        "quantity": 2,
        "unit_price": "25.00",
        "subtotal": "50.00"
      },
      {
        "id": 2,
        "product": {
          "id": 2,
          "name": "USB Keyboard",
          "price": "25.00"
        },
        "quantity": 1,
        "unit_price": "25.00",
        "subtotal": "25.00"
      }
    ],
    "payment": {
      "id": 1,
      "reference": null,
      "amount": "75.00",
      "status": "pending",
      "paid_at": null
    },
    "created_at": "2026-04-20T09:00:00.000000Z",
    "updated_at": "2026-04-20T09:00:00.000000Z"
  }
}
```

### Not Found / Unauthorized Response (404)

```json
{
  "success": false,
  "message": "Order not found",
  "data": null
}
```

---

# Payments

## Confirm Payment

**POST** `/api/orders/{order}/payments/confirm`

### Headers

```txt
Authorization: Bearer TOKEN
```

### Path Parameters

| Parameter | Type | Required | Description |
|---|---|---:|---|
| order | integer | yes | Order ID |

### Request Fields

| Field | Type | Required | Rules |
|---|---|---:|---|
| reference | string | yes | max:255, unique:payments,reference |
| amount | numeric | yes | min:0.01 |

### Request Example

```json
{
  "reference": "PAY-20260420-ABC123",
  "amount": 75.00
}
```

### Success Response (200)

```json
{
  "success": true,
  "message": "Payment confirmed successfully",
  "data": {
    "payment": {
      "id": 1,
      "order_id": 1,
      "reference": "PAY-20260420-ABC123",
      "amount": "75.00",
      "status": "success",
      "paid_at": "2026-04-20T09:30:00.000000Z",
      "created_at": "2026-04-20T09:00:00.000000Z",
      "updated_at": "2026-04-20T09:30:00.000000Z"
    },
    "order": {
      "id": 1,
      "order_number": "ORD-20260420-0001",
      "status": "paid",
      "total_amount": "75.00"
    }
  }
}
```

### Validation Error Example (422)

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "reference": [
      "The reference field is required."
    ]
  }
}
```

### Business Error Example (422)

```json
{
  "success": false,
  "message": "Payment amount does not match order total",
  "data": null
}
```

---

# Resources Structure

This is the recommended response structure per resource.

## Category Resource

```json
{
  "id": 1,
  "name": "Electronics",
  "slug": "electronics",
  "description": "Electronic products",
  "is_active": true,
  "created_at": "2026-04-20T09:00:00.000000Z",
  "updated_at": "2026-04-20T09:00:00.000000Z"
}
```

## Product Resource

```json
{
  "id": 1,
  "category": {
    "id": 1,
    "name": "Electronics",
    "slug": "electronics"
  },
  "name": "Wireless Mouse",
  "slug": "wireless-mouse",
  "description": "Rechargeable wireless mouse",
  "price": "25.00",
  "stock": 48,
  "is_active": true,
  "created_at": "2026-04-20T09:00:00.000000Z",
  "updated_at": "2026-04-20T09:00:00.000000Z"
}
```

## Order Item Resource

```json
{
  "id": 1,
  "product": {
    "id": 1,
    "name": "Wireless Mouse",
    "price": "25.00"
  },
  "quantity": 2,
  "unit_price": "25.00",
  "subtotal": "50.00"
}
```

## Payment Resource

```json
{
  "id": 1,
  "order_id": 1,
  "reference": "PAY-20260420-ABC123",
  "amount": "75.00",
  "status": "success",
  "paid_at": "2026-04-20T09:30:00.000000Z",
  "created_at": "2026-04-20T09:00:00.000000Z",
  "updated_at": "2026-04-20T09:30:00.000000Z"
}
```

## Order Resource

```json
{
  "id": 1,
  "order_number": "ORD-20260420-0001",
  "status": "paid",
  "total_amount": "75.00",
  "user": {
    "id": 1,
    "name": "Brian Moyo",
    "email": "brian@example.com"
  },
  "items": [
    {
      "id": 1,
      "product": {
        "id": 1,
        "name": "Wireless Mouse",
        "price": "25.00"
      },
      "quantity": 2,
      "unit_price": "25.00",
      "subtotal": "50.00"
    }
  ],
  "payment": {
    "id": 1,
    "reference": "PAY-20260420-ABC123",
    "amount": "75.00",
    "status": "success",
    "paid_at": "2026-04-20T09:30:00.000000Z"
  },
  "created_at": "2026-04-20T09:00:00.000000Z",
  "updated_at": "2026-04-20T09:30:00.000000Z"
}
```

---

# Notes on Internal Flow

## Create Order
When `POST /api/orders` is called:

1. validate request
2. start database transaction
3. create order
4. create order items
5. deduct stock
6. calculate total
7. commit transaction
8. dispatch `OrderPlaced` event
9. listener creates pending payment
10. listener dispatches order confirmation job

## Confirm Payment
When `POST /api/orders/{order}/payments/confirm` is called:

1. validate request
2. locate order and payment
3. confirm amount matches order total
4. update payment status to `success`
5. dispatch `PaymentSucceeded` event
6. listener marks order as `paid`
7. listener dispatches receipt job

---

# Optional Future Endpoints

These are not required for MVP, but can be added later.

## Create Category
**POST** `/api/categories`

## Update Category
**PUT** `/api/categories/{id}`

## Delete Category
**DELETE** `/api/categories/{id}`

## Create Product
**POST** `/api/products`

## Update Product
**PUT** `/api/products/{id}`

## Delete Product
**DELETE** `/api/products/{id}`

These are good if you later add admin endpoints.

---

# Suggested Protected Routes

Protected:
- `POST /api/logout`
- `POST /api/orders`
- `GET /api/orders`
- `GET /api/orders/{id}`
- `POST /api/orders/{order}/payments/confirm`

Public:
- `POST /api/register`
- `POST /api/login`
- `GET /api/categories`
- `GET /api/categories/{id}`
- `GET /api/products`
- `GET /api/products/{id}`

---

# Suggested Validation Summary

## Register
- name required|string|max:255
- email required|email|unique
- password required|min:8|confirmed

## Login
- email required|email
- password required|string

## Create Order
- items required|array|min:1
- items.*.product_id required|exists:products,id
- items.*.quantity required|integer|min:1

## Confirm Payment
- reference required|string|max:255|unique:payments,reference
- amount required|numeric|min:0.01

---

# Suggested Response Messages

- User registered successfully
- Login successful
- Logged out successfully
- Categories retrieved successfully
- Category retrieved successfully
- Products retrieved successfully
- Product retrieved successfully
- Order created successfully
- Orders retrieved successfully
- Order retrieved successfully
- Payment confirmed successfully
- Validation failed
- Invalid credentials
- Category not found
- Product not found
- Order not found
- Payment amount does not match order total
- Insufficient stock for product {product_name}

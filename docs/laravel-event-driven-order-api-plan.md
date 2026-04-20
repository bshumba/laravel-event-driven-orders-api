# Laravel Event-Driven Order API — Development Plan

## Project Goal

Build a **very small Laravel API** that showcases:

- Jobs
- Events
- Listeners
- Database transactions
- Caching
- Repository pattern
- Service layer
- API Resources
- Categories

The project should stay small enough to finish, but strong enough to demonstrate production-style Laravel backend architecture.

---

# Suggested GitHub Repository Name

Pick one of these:

- `laravel-event-driven-order-api`
- `laravel-jobs-events-demo`
- `laravel-event-driven-orders-demo`

Recommended:

**`laravel-event-driven-order-api`**

---

# Core Domain

This API is a **mini order processing system**.

Users can:

- Register and log in
- Browse categories
- Browse products
- Place orders
- Simulate payment confirmation
- View their own orders

System showcases:

- **Transaction** when placing an order
- **Event** when order is placed
- **Listener** reacting to that event
- **Job** for background work
- **Caching** for product/category reads
- **Repository pattern** for data access

---

# Maximum Table Count

Keep it to **5 custom tables max**.

You already get `users` from Laravel, so the custom tables can be:

1. `categories`
2. `products`
3. `orders`
4. `order_items`
5. `payments`

This is perfect.

---

# Database Schema

## 1. users
Laravel default users table.

Suggested fields:
- id
- name
- email
- password
- email_verified_at
- created_at
- updated_at

---

## 2. categories

Purpose:
- Group products

Columns:
- id
- name
- slug
- description nullable
- is_active boolean default true
- created_at
- updated_at

Rules:
- `name` unique
- `slug` unique

---

## 3. products

Purpose:
- Store items that can be ordered

Columns:
- id
- category_id foreign key
- name
- slug
- description nullable
- price decimal(12,2)
- stock integer default 0
- is_active boolean default true
- created_at
- updated_at

Rules:
- `category_id` references `categories.id`
- `slug` unique

---

## 4. orders

Purpose:
- Store customer orders

Columns:
- id
- user_id foreign key
- order_number unique
- status
- total_amount decimal(12,2) default 0
- created_at
- updated_at

Recommended status enum values:
- `pending`
- `paid`
- `cancelled`

---

## 5. order_items

Purpose:
- Store products belonging to an order

Columns:
- id
- order_id foreign key
- product_id foreign key
- quantity integer
- unit_price decimal(12,2)
- subtotal decimal(12,2)
- created_at
- updated_at

---

## 6. payments

Purpose:
- Store payment information for orders

Columns:
- id
- order_id foreign key unique
- reference unique nullable
- amount decimal(12,2)
- status
- paid_at nullable
- created_at
- updated_at

Recommended status enum values:
- `pending`
- `success`
- `failed`

---

# Relationships

## User
- hasMany Orders

## Category
- hasMany Products

## Product
- belongsTo Category
- hasMany OrderItems

## Order
- belongsTo User
- hasMany OrderItems
- hasOne Payment

## OrderItem
- belongsTo Order
- belongsTo Product

## Payment
- belongsTo Order

---

# Features to Build

## Auth
- Register
- Login
- Logout
- Protected routes with Sanctum

## Categories
- List categories
- Show single category
- Admin can create/update/delete later if needed

## Products
- List products
- Filter by category
- Show single product

## Orders
- Create order
- Get my orders
- Get single order

## Payments
- Confirm payment manually for demo purposes

---

# Architecture to Showcase

Use this structure:

```text
app/
├── Enums/
├── Events/
├── Http/
│   ├── Controllers/Api/
│   ├── Requests/
│   └── Resources/
├── Jobs/
├── Listeners/
├── Models/
├── Repositories/
├── Services/
```

---

# Recommended Enums

Create enum classes instead of raw strings.

## OrderStatusEnum
- Pending = `pending`
- Paid = `paid`
- Cancelled = `cancelled`

## PaymentStatusEnum
- Pending = `pending`
- Success = `success`
- Failed = `failed`

---

# Events to Create

Keep it simple.

## 1. OrderPlaced
Fire this after a successful order creation.

Payload:
- Order instance

## 2. PaymentSucceeded
Fire this after payment is confirmed.

Payload:
- Payment instance
- Order instance

---

# Listeners to Create

## For `OrderPlaced`
### 1. CreatePendingPaymentListener
Creates a pending payment record for the order.

### 2. QueueOrderConfirmationListener
Dispatches a job to send order confirmation.

## For `PaymentSucceeded`
### 1. MarkOrderAsPaidListener
Updates order status to paid.

### 2. QueueReceiptListener
Dispatches a job to send a receipt.

---

# Jobs to Create

## 1. SendOrderConfirmationJob
Purpose:
- Simulate sending order confirmation email

## 2. SendReceiptJob
Purpose:
- Simulate sending payment receipt email

Optional:
- `WarmProductsCacheJob`

But do not add too many jobs at the beginning.

---

# Where Transactions Are Used

## Place Order Flow
This is your main transaction showcase.

Inside one transaction:

1. Validate requested products
2. Check stock
3. Create order
4. Create order items
5. Deduct stock
6. Calculate total
7. Save order total

If any step fails:
- roll back everything

Use:
```php
DB::transaction(function () {
    // logic
});
```

This is the strongest transaction example in the whole project.

---

# Where Caching Is Used

Yes, caching is absolutely possible and should be included.

## Best places to cache

### 1. Categories list
```php
Cache::remember('categories.all', 3600, fn () => ...);
```

### 2. Product list
```php
Cache::remember('products.all', 3600, fn () => ...);
```

### 3. Single product
```php
Cache::remember("products.{$id}", 3600, fn () => ...);
```

### 4. Products by category
```php
Cache::remember("categories.{$categoryId}.products", 3600, fn () => ...);
```

## Cache invalidation
When category/product changes:
- forget related cache keys

This is important because it shows you understand real caching, not just `remember()`.

---

# Should You Add Repository Pattern?

Yes, but keep it light.

Use repositories for:
- CategoryRepository
- ProductRepository
- OrderRepository
- PaymentRepository

Do not overcomplicate it.

Repositories should mainly handle:
- queries
- persistence
- reusable data access

Services should handle:
- business rules
- transactions
- orchestration
- events

---

# API Resources to Create

Use API Resources so the project looks polished.

## Suggested resources
- CategoryResource
- ProductResource
- OrderItemResource
- OrderResource
- PaymentResource
- UserResource if needed

---

# Endpoints

## Auth
- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`

## Categories
- `GET /api/categories`
- `GET /api/categories/{id}`

## Products
- `GET /api/products`
- `GET /api/products/{id}`

Optional filter:
- `GET /api/products?category_id=1`

## Orders
- `POST /api/orders`
- `GET /api/orders`
- `GET /api/orders/{id}`

## Payments
- `POST /api/orders/{order}/payments/confirm`

---

# Request Example

## Create Order
```json
{
  "items": [
    {
      "product_id": 1,
      "quantity": 2
    },
    {
      "product_id": 4,
      "quantity": 1
    }
  ]
}
```

## Confirm Payment
```json
{
  "reference": "PAY-12345",
  "amount": 89.99
}
```

---

# Development Order

This is the best order to build it without confusion.

## Phase 1 — Project Setup
1. Create Laravel project
2. Install Sanctum
3. Configure database
4. Configure queue
5. Configure cache
6. Set up folder structure
7. Create enums
8. Create base response helpers if you use them

Goal:
- clean foundation

---

## Phase 2 — Database Design
1. Create migrations for:
   - categories
   - products
   - orders
   - order_items
   - payments
2. Add foreign keys
3. Add useful indexes
4. Run migrations

Goal:
- stable schema first

---

## Phase 3 — Models and Relationships
1. Create models
2. Add fillable fields
3. Add relationships
4. Cast enum/status fields if needed

Goal:
- get Eloquent right before business logic

---

## Phase 4 — Seeders and Factories
1. Create category seeder
2. Create product seeder
3. Optionally create user seeder
4. Generate sample data

Goal:
- make testing easier

---

## Phase 5 — Auth API
1. Register endpoint
2. Login endpoint
3. Logout endpoint
4. Sanctum token auth
5. Protect private routes

Goal:
- usable API authentication

---

## Phase 6 — Categories API
1. List categories
2. Show single category
3. Add API Resources
4. Add caching

Goal:
- simple read module
- first place to demonstrate caching

---

## Phase 7 — Products API
1. List products
2. Show single product
3. Filter by category
4. Add API Resources
5. Add caching

Goal:
- second read module
- good repository practice

---

## Phase 8 — Repositories
Create repositories for:
1. CategoryRepository
2. ProductRepository
3. OrderRepository
4. PaymentRepository

Start simple:
- `getAll`
- `findById`
- `create`
- `update`

Goal:
- showcase repository pattern without forcing everything through it

---

## Phase 9 — Order Creation Feature
This is the most important part.

Build:
1. CreateOrderRequest
2. OrderService
3. transactional order placement
4. stock validation
5. total calculation
6. save order items
7. reduce stock

After successful commit:
8. dispatch `OrderPlaced` event

Goal:
- showcase transactions + service layer + event trigger

---

## Phase 10 — Events and Listeners
Create:
1. `OrderPlaced`
2. `CreatePendingPaymentListener`
3. `QueueOrderConfirmationListener`

Register listeners.

Goal:
- show decoupled architecture

---

## Phase 11 — Jobs
Create:
1. `SendOrderConfirmationJob`
2. `SendReceiptJob`

Update listeners to dispatch jobs.

Goal:
- background processing demo

---

## Phase 12 — Payment Confirmation
Build:
1. ConfirmPaymentRequest
2. PaymentService
3. update payment to success
4. dispatch `PaymentSucceeded` event

Listeners:
- `MarkOrderAsPaidListener`
- `QueueReceiptListener`

Goal:
- complete order lifecycle

---

## Phase 13 — Order Retrieval
1. Get authenticated user's orders
2. Get single order
3. Load order items, products, payment
4. Return via API Resource

Goal:
- make project look complete

---

## Phase 14 — Cache Invalidation
When category/product is created or updated later:
- forget list cache
- forget single item cache
- forget category-based product cache

Goal:
- demonstrate real caching discipline

---

## Phase 15 — Testing
Write tests for:
1. auth
2. category listing
3. product listing
4. order placement
5. insufficient stock
6. payment confirmation
7. event dispatch
8. queued jobs

Goal:
- strong portfolio signal

---

## Phase 16 — Documentation
Create:
1. README
2. endpoint documentation
3. setup instructions
4. architecture explanation
5. queue/cache explanation

Goal:
- make repo review-friendly

---

# Recommended Build Priority Summary

If you want the shortest clean order, follow this:

1. Setup project
2. Migrations
3. Models and relationships
4. Seeders
5. Auth
6. Categories API
7. Products API with caching
8. Repositories
9. Order creation with transaction
10. OrderPlaced event
11. Listeners
12. Jobs
13. Payment confirmation
14. PaymentSucceeded event
15. Order retrieval
16. Tests
17. README

---

# Important Rules While Building

## Keep controllers thin
Controllers should only:
- validate
- call service
- return resource/response

## Put business logic in services
Examples:
- OrderService
- PaymentService

## Put query logic in repositories
Examples:
- ProductRepository
- OrderRepository

## Keep events focused
Events should describe something that already happened.

Good:
- `OrderPlaced`
- `PaymentSucceeded`

Bad:
- `CreatePaymentNow`

## Keep listeners decoupled
Each listener should have one responsibility.

---

# Minimal MVP Scope

If you want to finish faster, the MVP should include only:

- auth
- categories list
- products list
- create order
- order placed event
- pending payment listener
- send confirmation job
- confirm payment
- payment succeeded event
- mark order paid listener
- send receipt job
- product/category caching

That alone is enough to showcase the architecture.

---

# Nice Extras After MVP

Only add these after core features work:

- admin product/category CRUD
- cache invalidation on update
- PHPUnit/Pest coverage
- Swagger/Scramble docs
- rate limiting
- Docker
- CI pipeline

---

# What This Project Will Showcase on GitHub

By the end, this API will clearly demonstrate:

- Laravel API design
- Sanctum authentication
- Eloquent relationships
- database transactions
- events
- listeners
- jobs and queues
- caching
- repository pattern
- service layer
- API Resources
- clean project structure

---

# Suggested README Sections

Your README should include:

1. Project overview
2. Features
3. Tech stack
4. Architecture
5. Database schema
6. Installation
7. Queue setup
8. Cache setup
9. API endpoints
10. Example requests/responses
11. Testing
12. Future improvements

---

# Final Advice

Do not start with jobs/events first.

Build in this order:
- schema
- relationships
- auth
- read endpoints
- transactional order creation
- events
- listeners
- jobs
- payment confirmation
- caching polish
- tests
- docs

That order keeps the project small, stable, and easy to finish.

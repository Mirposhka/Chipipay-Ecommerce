# ChiPipay E-Commerce — System Design & Architecture

This document describes the production-oriented system design of **ChiPipay**, a full-stack Laravel 8 e-commerce platform built for a local retail store. It documents the relational data model, transactional checkout & inventory invariants, failure-resilient PayPal payment architecture, guest-to-user cart merge, and RBAC security model.

---

## 1. High-Level System Architecture

ChiPipay follows a **Modular Monolith** architecture—the industry standard for small-to-mid-sized D2C e-commerce platforms—separating concerns cleanly across Storefront, Customer Portal, Admin Backoffice, and Payment Integrations while maintaining strict ACID database transactions.

```mermaid
flowchart LR
    Guest["Storefront Guest"] -->|Session Cart / Browse| Web["Laravel 8 Web App"]
    Customer["Authenticated Customer"] -->|Cart / Checkout / Account| Web
    Admin["Store Administrator"] -->|Catalog / Orders / Analytics| Web

    Web -->|ACID Transactions + Row Locks| DB[("SQLite / MySQL / PostgreSQL")]
    Web -->|REST v2 Create & Capture| PayPal["PayPal Hosted Checkout"]
    PayPal -->|Async Webhook POST /webhooks/paypal| Web
    Web -->|Order & Status Emails| Mail["Mail Driver (SMTP / Log)"]
    Web -->|PDF Generation| DomPDF["DomPDF Invoice Engine"]
```

---

## 2. Entity-Relationship Diagram (Core Commerce Schema)

```mermaid
erDiagram
    USERS ||--o{ CARTS : owns
    USERS ||--o{ ORDERS : places
    USERS ||--o{ WISHLISTS : saves
    USERS ||--o{ PRODUCT_REVIEWS : writes
    USERS ||--o{ ORDER_STATUS_HISTORIES : records

    CATEGORIES ||--o{ PRODUCTS : categorizes
    BRANDS ||--o{ PRODUCTS : brands
    PRODUCTS ||--o{ PRODUCT_VARIANTS : "has SKUs"
    PRODUCTS ||--o{ CARTS : "added to"
    PRODUCTS ||--o{ PRODUCT_REVIEWS : receives

    SHIPPINGS ||--o{ ORDERS : "ships via"
    ORDERS ||--o{ ORDER_ITEMS : "snapshots permanently"
    ORDERS ||--o{ CARTS : "links checkout rows"
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : "tracks audit trail"

    PRODUCT_VARIANTS {
        bigint id PK
        bigint product_id FK
        string sku UK
        string label
        decimal price_override
        int stock
        string status "active | inactive"
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        bigint variant_id FK
        string sku
        string product_title
        string variant_label
        decimal unit_price
        int quantity
        decimal line_total
    }

    ORDERS {
        bigint id PK
        string order_number UK
        bigint user_id FK
        bigint shipping_id FK
        decimal sub_total
        decimal coupon
        decimal total_amount
        string payment_method "cod | paypal"
        string payment_status "unpaid | paid"
        string payment_reference "PayPal Order ID"
        string idempotency_key UK "Prevents double submit"
        string status "new | process | delivered | cancel"
    }

    ORDER_STATUS_HISTORIES {
        bigint id PK
        bigint order_id FK
        string from_status
        string to_status
        bigint changed_by FK
        string note
        timestamp created_at
    }
```

---

## 3. Transactional Checkout, Idempotency & PayPal Sequence

Every checkout submission enforces **five real-world e-commerce invariants**:
1. **Idempotency Key (`orders.idempotency_key`):** Prevents duplicate orders and double stock deductions if a shopper double-clicks or retries a timed-out request.
2. **Pessimistic Row Locking (`lockForUpdate()`):** Locks both the user's active `carts` rows and the referenced `products` rows inside `DB::transaction()` to prevent overselling under concurrent checkouts.
3. **Server-Side Price Recomputation:** Never trusts client-submitted prices or totals; recalculates unit discounts, active coupons, and shipping costs server-side.
4. **Hosted PCI-DSS Offloading:** Card credentials never touch the server; PayPal REST v2 handles hosted approval and server-side capture.
5. **Asynchronous Webhook Reconciliation (`POST /webhooks/paypal`):** Reconciles `PAYMENT.CAPTURE.COMPLETED`, `REFUNDED`, and `DENIED` events even if the shopper closes their browser before returning to `/payment/success`.

```mermaid
sequenceDiagram
    actor Shopper
    participant Checkout as OrderController
    participant DB as Relational DB
    participant PayPal as PayPal REST v2
    participant Mail as OrderLifecycleNotification

    Shopper->>Checkout: POST /cart/order (with idempotency_key)
    Checkout->>DB: Check existing order by (user_id, idempotency_key)
    alt Duplicate submission
        Checkout-->>Shopper: Redirect to existing order (no double charge)
    else New checkout
        Checkout->>DB: BEGIN TRANSACTION
        Checkout->>DB: SELECT carts & products FOR UPDATE
        Checkout->>DB: Verify stock >= quantity & recompute totals
        Checkout->>DB: INSERT order + order_status_histories ('new')
        Checkout->>DB: DECREMENT products.stock & bind carts.order_id
        Checkout->>DB: COMMIT
        Checkout->>Mail: Send Order Confirmation Email
        alt Payment Method = COD
            Checkout-->>Shopper: Redirect to Order Detail (/user/order/show/{id})
        else Payment Method = PayPal
            Checkout->>PayPal: createOrder(intent: CAPTURE)
            PayPal-->>Checkout: approval_url + paypal_order_id
            Checkout->>DB: Save payment_reference = paypal_order_id
            Checkout-->>Shopper: Redirect to PayPal Hosted Checkout
            Shopper->>PayPal: Approves payment
            PayPal-->>Shopper: Return to GET /payment/success?token=...
            Checkout->>PayPal: capturePaymentOrder(token)
            Checkout->>DB: Verify amount match, set payment_status = 'paid' + audit log
            PayPal--)Checkout: Async POST /webhooks/paypal (backup reconciliation)
        end
    end
```

---

## 4. Guest Cart & Seamless Login Merge

- Guests can add, update, remove items, and preview promo codes in `session('guest_cart')` with live stock checks (`CartController`).
- When the guest signs in (`FrontendController::loginSubmit`) or creates an account (`FrontendController::registerSubmit`), `CartController::mergeGuestCartForUser()` runs inside a `DB::transaction()` with row locks to merge session quantities into the persistent `carts` table, capped at available stock, and clears `guest_cart`.

---

## 5. Order Fulfillment State Machine

```mermaid
stateDiagram-v2
    [*] --> new: Checkout committed (stock deducted)
    new --> process: Admin begins fulfillment
    process --> delivered: Courier confirms delivery
    new --> cancel: Admin/Customer cancels or PayPal abandoned (stock restored)
    process --> cancel: Admin cancels (stock restored)
    delivered --> [*]
    cancel --> [*]
```

Every transition appends an immutable record to `order_status_histories` (capturing `from_status`, `to_status`, `changed_by`, optional note, and timestamp) and triggers an `OrderLifecycleNotification` email to the customer.

---

## 6. Security & Role-Based Access Control (RBAC)

| Surface | Guard / Middleware | Ownership & Integrity Controls |
| --- | --- | --- |
| Storefront & Guest Bag | `web` | CSRF protection, parameterized Eloquent queries, live stock caps |
| Customer Portal (`/user/*`) | `user` (`auth`) | Strict `where('user_id', auth()->id())` scoping on orders, PDFs, reviews, comments |
| Admin Backoffice (`/admin/*`) | `auth`, `admin` | Role enforcement via `Admin` middleware; status transitions logged with `changed_by` |
| Order Tracking (`POST /product/track/order`) | `web` | Guests must supply matching `order_number` + checkout `email`; logged-in users scoped to their own orders |
| PayPal Webhook (`POST /webhooks/paypal`) | CSRF-exempt | Verifies PayPal transmission signature headers when `PAYPAL_WEBHOOK_ID` is configured; idempotent DB updates |

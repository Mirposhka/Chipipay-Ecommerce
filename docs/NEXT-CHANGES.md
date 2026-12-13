# ChiPipay Next Changes

**Status:** proposed backlog for the next iteration after v1. None of these changes are implemented yet.

This document captures the highest-value gaps between the current v1 storefront and the behaviour shoppers expect from a modern local e-commerce site. Keep the scope focused on core commerce quality; see [What You Do Not Need](#what-you-do-not-need-avoid-over-engineering) at the end.

## 1. Add a Storefront "Order Confirmed" Step and a Buy Now Button

**Current behaviour**

- Checkout shows `1. Shopping Bag → 2. Shipping & Payment → 3. Confirmation`, but "Place Order" redirects the customer to the dashboard order page (`/user/order/show/{id}`) for Cash on Delivery, or to PayPal for PayPal.
- Product pages only offer **Add to Bag**; there is no shortcut from a product straight to checkout.

**Target behaviour**

- Product pages show **Add to Bag** and **Buy Now**. Buy Now sends the chosen product, variant, and quantity straight to checkout.
- A successful order lands on a clean storefront **Step 3 Order Confirmed / Thank You** page showing:
  - order number
  - delivery summary (name, address, shipping method)
  - payment instructions for COD or pending PayPal
  - **Track Order** and **Download Receipt PDF** actions
- Keep the customer dashboard order page as the long-term order detail view; the confirmation page is the immediate post-purchase step.

**Acceptance criteria**

- Step 3 is a storefront route, not a redirect to `/user/order/show/{id}`.
- The confirmation page matches the placed order and is scoped to its owner.
- Buy Now works for simple products and variants, respects stock, and reuses the same checkout validation as the cart.
- COD reaches the confirmation page; PayPal reaches it after a successful capture.

**Relevant files**

- `resources/views/frontend/pages/checkout.blade.php`
- `resources/views/frontend/pages/product_detail.blade.php`
- `app/Http/Controllers/OrderController.php`
- `app/Http/Controllers/PaypalController.php`
- `routes/web.php`

## 2. Saved Shipping Address and Checkout Auto-Fill

**Current behaviour**

- First name, last name, and email pre-fill from the logged-in account (`$nameParts`, `auth()->user()->email`).
- Phone, country, postal code, and address lines only use `old()` values, so customers re-type their delivery details on every checkout.
- The `users` table has no address; delivery details are saved only per order (`first_name`, `phone`, `address1`, `post_code`, `country`), so nothing can pre-fill the next checkout.

**Target behaviour**

- Customers can save a default delivery address in their profile, or the app can auto-save it from their last order.
- Checkout pre-fills the saved address for logged-in customers.
- Customers can still edit the address for a single order without losing the saved default unless they explicitly update it.

**Acceptance criteria**

- A first-time customer can save an address during checkout or from the profile.
- The next checkout pre-fills name, phone, address lines, country, and postal code.
- Updating the saved address persists and is used on future orders.
- Checkout still requires login (`user` middleware); nothing changes for the auth gate.

**Relevant files**

- `resources/views/frontend/pages/checkout.blade.php`
- `app/Http/Controllers/HomeController.php`
- `app/Models/User.php`
- `database/migrations/` (new address columns, or a new `addresses` table)

## 3. Customer Order Cancellation as a Status Change, Not a Hard Delete

**Current behaviour**

- When a customer cancels a pending (`new`), unpaid order in `/user`, `userOrderDelete` restores the reserved stock, deletes the linked cart rows, and deletes the order row itself. The order vanishes from both customer and admin history.

**Target behaviour**

- Cancelling a pending order keeps the order record and sets `status = 'cancel'`.
- The audit timeline records who cancelled it and the reason.
- Reserved SKU/product stock is restored atomically in the same transaction.
- The cancelled order remains visible to both the customer and the admin.

**Acceptance criteria**

- The order row still exists after cancellation.
- A status-history row records `new → cancel`, the acting user, the reason, and a timestamp.
- Product and variant stock are restored exactly once.
- Paid orders and orders already in `process` or `delivered` cannot be cancelled directly by the customer; the existing safeguards stay in place.
- Customer and admin order pages show the cancelled status instead of an empty history entry.

**Relevant files**

- `app/Http/Controllers/HomeController.php`
- `app/Models/Order.php`
- `resources/views/user/order/show.blade.php`
- `resources/views/backend/order/show.blade.php`

## 4. "Verified Purchase" Product Reviews

**Current behaviour**

- Any logged-in account can post a review on any product, even without ordering it. There is no purchase check or verified badge.

**Target behaviour**

Choose one policy before implementation:

1. **Gate reviews:** only customers with a delivered order containing that product can review it.
2. **Badge only:** anyone can review, but reviews from customers with a delivered order show a **Verified Purchase** badge.

The badge option is lower friction; gating is stronger. Either way, the review page should make the purchase status visible.

**Acceptance criteria**

- The app determines whether the reviewer has a delivered order containing the product.
- A **Verified Purchase** badge is rendered when that condition is true.
- If reviews are gated, the review form is blocked with a clear message for unverified customers.
- Existing reviews and admin moderation continue to work.

**Relevant files**

- `app/Http/Controllers/ProductReviewController.php`
- `app/Models/ProductReview.php`
- `resources/views/frontend/pages/product_detail.blade.php`

## 5. Real-World Coupon Rules: Minimum Spend, Expiry, and Usage Limit

**Current behaviour**

- Coupons only store `code`, `type`, `value`, and `status`; the helper only checks whether the coupon is active.
- Coupons never expire, have unlimited redemptions, and have no minimum basket spend.

**Target behaviour**

- Coupons enforce:
  - minimum order amount (for example, "₱150 off with a minimum spend of ₱1,000")
  - expiration date
  - maximum number of uses
- Admin coupon forms expose the new fields.
- Checkout shows clear messages for expired, under-minimum, or exhausted coupons.

**Acceptance criteria**

- An expired coupon is rejected with a clear message.
- A coupon below its minimum spend is rejected with a clear message.
- A coupon at its usage limit cannot be applied.
- Usage is incremented atomically when an order is placed, not when the coupon is merely previewed.
- Existing percentage and fixed-value discounts continue to calculate correctly.

**Relevant files**

- `database/migrations/2020_07_16_053240_create_coupons_table.php`
- `app/Models/Coupon.php`
- `app/Http/Helpers.php`
- `app/Http/Controllers/CouponController.php`
- `resources/views/frontend/pages/checkout.blade.php`

## 6. Local Philippine Payment Options: GCash / Maya alongside COD and PayPal

**Current behaviour**

- Checkout only offers Cash on Delivery and PayPal. The order validation accepts only `cod` and `paypal`.

**Target behaviour**

Add a local payment path for Philippine buyers, using either:

1. **Manual InstaPay QR + reference number:** the customer scans a GCash/Maya QR, submits the reference number, and an admin verifies the payment; or
2. **PayMongo Sandbox:** a hosted local payment flow that returns a payment result to the order.

In either case the order remains `unpaid` until payment is verified. The admin order page should show the reference or payment result and provide a verification action with an audit note.

**Acceptance criteria**

- Checkout shows GCash and/or Maya alongside COD and PayPal.
- The customer sees clear payment instructions and a field for the reference number when using the manual flow.
- The order is not marked paid automatically without admin or gateway verification.
- Admin verification updates `payment_status`, records who verified it, and appears in the order timeline.
- The customer sees the updated payment state on the order page.

**Relevant files**

- `resources/views/frontend/pages/checkout.blade.php`
- `app/Http/Controllers/OrderController.php`
- `resources/views/backend/order/show.blade.php`
- `routes/web.php`

## What You Do Not Need (Avoid Over-Engineering)

For a single local store capstone, skip:

- multi-vendor seller onboarding
- microservices
- live chat widgets
- complex AI recommendation engines

These add clutter without improving core commerce quality.

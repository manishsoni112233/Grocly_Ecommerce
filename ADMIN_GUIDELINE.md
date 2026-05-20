# Grocly – Admin Guideline

> Version 1.0 | Laravel 12 | Oracle ATP | APEX 24.2

---

## Table of Contents

1. [System Overview](#1-system-overview)
2. [Admin Access](#2-admin-access)
3. [Dashboard & Oracle APEX Integration](#3-dashboard--oracle-apex-integration)
4. [Trader Management](#4-trader-management)
5. [Trader Approvals](#5-trader-approvals)
6. [Trader Impersonation](#6-trader-impersonation)
7. [Database Schema Summary](#7-database-schema-summary)
8. [Business Rules](#8-business-rules)
9. [Payments](#9-payments)
10. [Hardware Integration](#10-hardware-integration)
11. [Troubleshooting](#11-troubleshooting)

---

## 1. System Overview

**Grocly** is a Laravel-based multi-vendor grocery marketplace. Three user roles exist:

| Role     | Description                         |
| -------- | ----------------------------------- |
| Admin    | Platform management & oversight     |
| Trader   | Shop owner – manages products/orders |
| Customer | End buyer – browses, carts, orders  |

**Tech Stack:** Laravel 12, PHP 8.2+, Oracle Autonomous Database, Blade + Tailwind CSS v4, Oracle APEX 24.2 (analytics), PayPal (payments).

---

## 2. Admin Access

### 2.1 Login URL

```
GET /admin/login
```

Admins use a **separate login page** from customers/traders. Credentials are stored in the `USERR` table with `Urole = 'admin'`.

### 2.2 Authentication Rules

- The login form is throttled – **5 attempts per minute**.
- On successful login, the session is created against the `web` guard.
- Only users with `Urole = 'admin'` AND `IsActive = 1` AND `IsVerified = 1` are allowed.
- Logout: `POST /logout` (shared endpoint).

### 2.3 Middleware Protection

All admin routes are guarded by the `admin` middleware (`AdminOnly.php`), which checks `auth()->user()->urole === 'admin'`.

---

## 3. Dashboard & Oracle APEX Integration

### 3.1 Dashboard

```
GET /admin/dashboard  →  AdminDashboardController@index
```

If `apex.url` is configured in `config/apex.php`, the dashboard **redirects** to the Oracle APEX admin workspace. Otherwise, it renders a local Blade view (`resources/views/admin/dashboard.blade.php`).

### 3.2 APEX Sidebar Links

When APEX is active, the sidebar includes:

| Link               | Description              |
| ------------------ | ------------------------ |
| Dashboard          | Main APEX dashboard      |
| Customers          | Customer analytics       |
| Traders            | Trader performance views |
| Products           | Product catalog insights |
| Orders             | Order management         |
| Reviews            | Review moderation        |
| Collection Slots   | Slot utilization         |
| Shop Gallery       | Shop overview            |
| ShopHub            | Full marketplace view    |

APEX page URLs are built via `ApexService.php` using `apex.url`, `apex.workspace`, and `apex.app_ids`.

### 3.3 Reporting

```
GET /trader/report  (admin only)
```

Redirects to the APEX report page for trader analytics.

---

## 4. Trader Management

### 4.1 Create a Trader Manually

```
POST /admin/traders  →  AdminDashboardController@store
```

The admin can create a trader directly (bypassing the public registration flow). In a single database transaction, the system:

1. Creates a `USERR` record with `Urole = 'trader'`, `IsVerified = 1`, `IsActive = 1`
2. Creates a `TRADER` record linked to the user
3. Creates a `SHOP` record linked to the trader

**Required fields:** FirstName, LastName, Email, Password, Phone, Business_Name, Business_Contact_Number, Shop_Name.

---

## 5. Trader Approvals

### 5.1 View Pending Approvals

```
GET /admin/trader-approvals  →  TraderApprovalController@index
```

Lists all users who registered as `trader` but have `IsVerified = 0` and `IsActive = 0`.

### 5.2 Approve a Trader

```
POST /admin/trader-approvals/{user}/approve  →  TraderApprovalController@approve
```

Sets `IsVerified = 1` and `IsActive = 1` on the user record. An email notification is sent via `TraderApprovedMail`.

**What happens after approval:**
- The trader can log in.
- They gain access to `/trader/dashboard` and all trader routes.
- They can manage their shops, products, orders, reviews, and collection slots.

---

## 6. Trader Impersonation

```
POST /admin/login-as-trader/{user}  →  AdminDashboardController@loginAsTrader
```

The admin can **log in as any trader** to view the platform from their perspective.

**How it works:**
1. The admin clicks "Login as Trader" next to a trader in the dashboard/approvals list.
2. The system logs out the admin and logs in as the target trader user.
3. The admin can browse the trader dashboard, products, orders, etc.
4. To return, use **"Return to Admin"** link (available in the trader sidebar when the session originates from an admin impersonation).

**Security:** The original admin's user ID is stored in the session so the return link works correctly.

---

## 7. Database Schema Summary

### Core Tables

| Table              | Purpose                      | Key Columns                                        |
| ------------------ | ---------------------------- | -------------------------------------------------- |
| `USERR`            | All user accounts            | User_ID, Email, passwrd, URole, IsVerified, IsActive |
| `ADMINS`           | Admin profiles               | Admin_ID (FK → USERR)                              |
| `CUSTOMER`         | Customer profiles            | Customer_ID (FK → USERR), Address_Line, City       |
| `TRADER`           | Trader profiles              | Trader_ID (FK → USERR), Business_Name              |
| `SHOP`             | Trader shops                 | Shop_ID, Trader_ID, Shop_Name, Shop_Type           |
| `CATEGORYS`        | Product categories           | Category_ID, Category_Name                         |
| `PRODUCT`          | Products per shop            | Product_ID, Shop_ID, Category_ID, Price, Stock     |
| `ORDERS`           | Customer orders              | Order_ID, Customer_ID, Collection_Slot_ID, Status  |
| `ORDER_PRODUCT`    | Items within orders          | Order_ID, Product_ID, Quantity, UnitPrice          |
| `COLLECTION_SLOT`  | Pickup time slots            | Collection_Slot_ID, Slot_Date, Time_Range, Max_Orders |
| `OFFER`            | Promotional offers per shop  | Offer_ID, Shop_ID, Discount_Percentage             |
| `OFFER_PRODUCT`    | Products linked to offers    | Offer_ID, Product_ID                               |
| `REVIEW`           | Product reviews              | Review_ID, Product_ID, Customer_ID, Rating, Status |
| `PAYMENT`          | Payment records              | Payment_ID, Order_ID, PayPalTransactionID, Amount  |
| `CART`             | Shopping carts               | Cart_ID, Customer_ID                               |
| `CART_PRODUCT`     | Items in cart                | Cart_ID, Product_ID, Quantity                      |
| `WISHLIST`         | Customer wishlists           | Wishlist_ID, Customer_ID                           |
| `WISHLIST_PRODUCT` | Items in wishlist            | Wishlist_ID, Product_ID                            |

### Order Statuses

The `Status` column in `ORDERS` is constrained to one of:

| Status          | Description                    |
| --------------- | ------------------------------ |
| `Pending`       | Order placed, awaiting pickup  |
| `Collected`     | Customer picked up the order   |
| `Cancelled`     | Order was cancelled            |
| `Completed`     | Order finalized                |

Payment `VerifStatus` tracks: `unpaid`, `paid`, or `refunded`.

---

## 8. Business Rules

Implemented as Oracle database triggers:

| Trigger                    | Behavior                                                     |
| -------------------------- | ------------------------------------------------------------ |
| User Validation            | Validates name, email, phone, and password format on insert/update |
| Shop Validation            | Shop name cannot be empty                                    |
| Product Validation         | Price must be > 0                                            |
| Slot Validation            | Collection slot dates must be in the future                  |
| Review Validation          | Limit reviews to max 100 words                               |
| 24hr Booking               | Orders must be placed >= 24 hours before slot; respects slot capacity |
| Auto-calculate Unit Price  | Order product unit price uses current product price, discounted if an offer applies |
| Auto-calculate Order Total | Sums all order product subtotals; applies loyalty discount if applicable |
| Deduct Stock               | Stock is decremented when an order is placed                 |
| Empty Cart After Order     | Customer's cart is cleared on successful order placement     |
| Restock on Cancel          | Stock is restored when an order is cancelled                 |
| Freeze Completed Orders    | Completed/Collected orders cannot be modified                |
| Product Name Overlap       | Prevents duplicate product names within the same shop        |

### Weekly Slot Generation

A stored procedure `GENERATE_WEEKLY_SLOTS` auto-creates collection slots for **Wednesday, Thursday, Friday** with time ranges `10-13`, `13-16`, `16-19`. Max orders per slot is configurable in `config/grocly.php`.

### Deployment Info

- **Timezone:** `Asia/Kathmandu`
- **Days:** Wednesday, Thursday, Friday
- **Slots:** 10–13, 13–16, 16–19
- **Max orders per slot:** 20 (configurable)

---

## 9. Payments

### PayPal Integration

- Payment processing via `srmklive/paypal` package.
- Sandbox/Live mode controlled by `config/paypal.php`.
- Workflow: Customer checks out → redirected to PayPal → on success, order status updated to `Pending` and VerifStatus to `paid`.
- Payment details stored in `PAYMENT` table with PayPalTransactionID, PayPalEmail, and Amount.

### Payment Endpoints

| Method | URI              | Description      |
| ------ | ---------------- | ---------------- |
| GET    | `/paypal/payment` | Initiate payment |
| GET    | `/paypal/success` | Success callback |
| GET    | `/paypal/cancel`  | Cancel callback  |

---

## 10. Hardware Integration

### Arduino Order Display (Python)

Three Python scripts in the project root:

| Script                    | Purpose                                          |
| ------------------------- | ------------------------------------------------ |
| `collect_order.py`        | CLI tool – connects to Arduino, fetches pending orders via API, displays on LCD, marks as "Collected" on button press |
| `arduino_order_display.py` | Background daemon – polls API every 1s, streams to Arduino LCD, handles button input |
| `find_ports.py`           | Utility to list available COM ports              |

**Arduino API Endpoints** (`routes/api.php`):

| Method | URI                             | Description                     |
| ------ | ------------------------------- | ------------------------------- |
| GET    | `/api/arduino/pending-orders`   | Returns list of pending order IDs |
| GET    | `/api/arduino/order/{id}`       | Returns full order details      |
| POST   | `/api/arduino/complete-order`   | Marks order as "Collected"      |

---

## 11. Troubleshooting

### Common Issues

| Issue                        | Possible Cause                                  |
| ---------------------------- | ----------------------------------------------- |
| Cannot log in as admin       | Incorrect Urole, IsActive=0, or IsVerified=0    |
| 419 Page Expired             | Session expired – CSRF token mismatch           |
| APEX redirect not working    | `apex.url` is not set in `config/apex.php`      |
| Oracle connection errors     | TNS wallet or `.env` database credentials wrong |
| Email not sending            | Check `config/mail.php` and `.env` SMTP settings |
| Trader approval email fails  | Trader may not have a valid email                |
| PayPal payment fails         | Check sandbox/live mode and PayPal credentials  |

### Configuration Files Reference

| File                 | Purpose                                |
| -------------------- | -------------------------------------- |
| `.env`               | Environment variables (DB, mail, etc.) |
| `config/apex.php`    | Oracle APEX workspace & page mappings  |
| `config/grocly.php`  | Slots, days, max orders                |
| `config/database.php` | Oracle connection with TNS wallet     |
| `config/paypal.php`  | PayPal API credentials and mode        |
| `config/auth.php`    | Authentication guards and providers    |
| `config/mail.php`    | SMTP / mail driver configuration       |

---

*This document is for internal administration of the Grocly platform.*

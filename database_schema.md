# Database Schema Design - Real Estate CMS

This design ensures data integrity with optimized types and foreign key constraints, following Laravel's migration best practices.

## 1. Core Authentication & Authorization
### `roles`
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | Auto-increment. |
| `name` | VARCHAR(50) | `admin`, `agent`, `user`. |
| `slug` | VARCHAR(50) | Unique identifier. |

### `users`
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | |
| `role_id` | BIGINT (FK) | References `roles.id`. |
| `name` | VARCHAR(255) | |
| `email` | VARCHAR(255) | Unique index. |
| `password` | VARCHAR(255) | |
| `phone` | VARCHAR(20) | |
| `avatar` | VARCHAR(255) | Nullable. |
| `timestamps` | | `created_at`, `updated_at`. |

---

## 2. Property Management
### `categories`
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | |
| `name` | VARCHAR(255) | Apartment, Villa, Office, etc. |
| `slug` | VARCHAR(255) | Unique index. |

### `properties`
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | |
| `user_id` | BIGINT (FK) | Created by (Agent/Admin). |
| `category_id` | BIGINT (FK) | Type of property. |
| `title` | VARCHAR(255) | |
| `slug` | VARCHAR(255) | Unique. |
| `description` | TEXT | |
| `price` | DECIMAL(15,2) | |
| `type` | ENUM | `sale`, `rent`. |
| `address` | VARCHAR(255) | |
| `lat`, `lng` | DECIMAL(10,8) | Map coordinates. |
| `area` | DECIMAL(8,2) | Square meters. |
| `bedrooms` | INT | |
| `bathrooms` | INT | |
| `status` | ENUM | `available`, `sold`, `pending`. |
| `is_featured` | BOOLEAN | Default 0. |

### `property_images`
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | |
| `property_id` | BIGINT (FK) | |
| `image_path` | VARCHAR(255) | |
| `is_main` | BOOLEAN | Default 0. |

---

## 3. Interactions & Transactions
### `appointments`
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | |
| `user_id` | BIGINT (FK) | Lead (Buyer/Tenant). |
| `property_id` | BIGINT (FK) | |
| `agent_id` | BIGINT (FK) | Reference to `users.id`. |
| `scheduled_at` | DATETIME | |
| `status` | ENUM | `pending`, `confirmed`, `cancelled`, `completed`. |
| `message` | TEXT | |

### `reviews`
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | |
| `user_id` | BIGINT (FK) | |
| `property_id` | BIGINT (FK) | |
| `rating` | TINYINT | 1-5. |
| `comment` | TEXT | |

### `payments`
| Column | Type | Description |
| :--- | :--- | :--- |
| `id` | BIGINT (PK) | |
| `user_id` | BIGINT (FK) | |
| `transaction_id`| VARCHAR(255) | External provider ID (Stripe/PayPal). |
| `amount` | DECIMAL(15,2) | |
| `payment_type` | VARCHAR(50) | Featured, Subscription, etc. |
| `status` | ENUM | `pending`, `success`, `failed`. |

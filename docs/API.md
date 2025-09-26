# 📖 API Documentation – All-in-One-Shop

## Authentication
- `POST /backend/api/auth/login.php` → Login with email & password
- `POST /backend/api/auth/register.php` → Create a new account
- `POST /backend/api/auth/logout.php` → Logout user
- `POST /backend/api/auth/refresh-token.php` → Refresh JWT

## Users
- `GET /backend/api/users/profile.php` → Get logged-in user profile
- `POST /backend/api/users/update-profile.php` → Update user info
- `POST /backend/api/users/change-password.php` → Change password

## Products
- `GET /backend/api/products/index.php` → List products
- `POST /backend/api/products/create.php` → Add product
- `GET /backend/api/products/search.php?q=keyword` → Search products
- `GET /backend/api/products/categories.php` → Get categories
- `GET /backend/api/products/featured.php` → Featured products

## Orders
- `GET /backend/api/orders/index.php` → List user orders
- `POST /backend/api/orders/create.php` → Place order
- `POST /backend/api/orders/update-status.php` → Update status
- `POST /backend/api/orders/cancel.php` → Cancel order
- `GET /backend/api/orders/history.php` → Order history

... (full docs for businesses, payments, reviews, delivery, investments, admin, notifications)

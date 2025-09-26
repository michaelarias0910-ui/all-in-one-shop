# 🛍️ All-in-One-Shop

All-in-One-Shop is a **multi-role platform** combining:
- 🛒 E-commerce  
- 🚚 Delivery system  
- 💼 Business seller portal  
- 🏍️ Rider system  
- 💰 Investment management  
- ⚙️ Admin dashboard  

---

## 📦 Features
- Customers → Browse products, cart, checkout, orders, reviews
- Businesses → Add/edit products, manage sales, analytics
- Riders → Delivery assignments, tracking, earnings
- Investors → Investment opportunities, portfolio, returns
- Admin → Manage users, businesses, products, settings

---

## 📂 Project Structure

All-in-One-Shop/
├── backend/ # API endpoints, classes, includes, middleware
├── frontend/ # HTML, CSS, JS, components, dashboards
├── database/ # Schema, migrations, seeders
├── config/ # Server configs, .env
├── docs/ # API, installation, user guide, deployment
├── tests/ # Unit, integration, API tests
├── scripts/ # Deploy, migrate, seed, backup


---

## 🚀 Installation

1. Clone repo  
   ```bash
   git clone https://github.com/yourusername/all-in-one-shop.git
   cd all-in-one-shop

2. Setup environment
cp config/.env.example .env
composer install
npm install


3. Run migrations & seed
php scripts/migrate.php
php scripts/seed.php


4. Start server
php -S localhost:8000 -t frontend/
<?php
// Application Configuration
define("APP_NAME", "All-in-One Shop");
define("APP_ENV", "development"); // change to production in live

// Database
define("DB_HOST", "localhost");
define("DB_NAME", "all_in_one_shop");
define("DB_USER", "root");
define("DB_PASS", "");

// JWT
define("JWT_SECRET", "supersecretkey123");
define("JWT_ISSUER", "all-in-one-shop.com");
define("JWT_EXPIRE_TIME", 3600); // 1 hour

// SMTP Email (for EmailService.php)
define("SMTP_HOST", "smtp.gmail.com");
define("SMTP_USER", "your-email@gmail.com");
define("SMTP_PASS", "yourpassword");

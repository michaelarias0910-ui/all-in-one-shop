INSERT INTO users (name, email, password, role, verified) VALUES
('Admin User', 'admin@shop.com', MD5('admin123'), 'admin', 1),
('John Doe', 'john@shop.com', MD5('password'), 'customer', 1),
('Jane Business', 'jane@shop.com', MD5('password'), 'business', 1),
('Rider One', 'rider@shop.com', MD5('password'), 'rider', 1),
('Investor Guy', 'investor@shop.com', MD5('password'), 'investor', 1);

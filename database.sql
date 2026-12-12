-- Database: toko_online (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS toko_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toko_online;

DROP TABLE IF EXISTS order_items, orders, products, categories, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  phone VARCHAR(25) NULL,
  address TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT NULL,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(14,2) NOT NULL,
  status ENUM('pending','paid','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
  shipping_name VARCHAR(100) NOT NULL,
  shipping_phone VARCHAR(25) NOT NULL,
  shipping_address TEXT NOT NULL,
  note VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(150) NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Data awal. Admin: admin@toko.com / admin123 | User: user@toko.com / user123
INSERT INTO users (name,email,password,role,phone,address) VALUES
('Administrator','admin@toko.com','$2y$12$dixbiZOv04o9GcohAIh1lu7Fa/UCsSdyEGnutJFQqE7Si24pP42P.','admin','081234567890','Purwokerto'),
('Pengguna Demo','user@toko.com','$2y$12$iQRX03d9kifpNgGpQ8AcKO2pc1B6gQ8yoXdZmSrB5BO6cbOD36cRi','user','081298765432','Jl. Contoh No. 1, Purwokerto');

INSERT INTO categories (name) VALUES ('Elektronik'),('Fashion'),('Aksesoris'),('Rumah Tangga');

INSERT INTO products (category_id,name,description,price,stock) VALUES
(1,'Headphone Bluetooth','Headphone nirkabel dengan baterai tahan 20 jam.',350000,25),
(1,'Power Bank 10000mAh','Power bank ringkas dengan fast charging.',180000,40),
(2,'Kaos Polos Premium','Kaos katun combed 30s, nyaman dipakai harian.',75000,100),
(2,'Jaket Hoodie','Hoodie fleece tebal, tersedia ukuran M-XL.',210000,30),
(3,'Dompet Kulit','Dompet kulit sintetis dengan banyak slot kartu.',95000,50),
(4,'Botol Minum 1L','Botol tumbler stainless tahan panas dan dingin.',65000,60);

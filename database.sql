CREATE DATABASE IF NOT EXISTS foodparcel CHARACTER SET utf8mb4;
USE foodparcel;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS riders;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100),
  password VARCHAR(100)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE riders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  password VARCHAR(100)
) DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100),
  phone VARCHAR(20),
  address TEXT,
  note TEXT,
  payment VARCHAR(30),
  items TEXT,
  total INT,
  status VARCHAR(20) DEFAULT 'Pending',
  rider_id INT DEFAULT NULL,
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8mb4;

INSERT INTO admins (email, password) VALUES
('admin@gmail.com', 'admin123');

INSERT INTO riders (name, email, password) VALUES
('Rahim Uddin', 'rahim@rider.com', 'rider123'),
('Karim Hossain', 'karim@rider.com', 'rider123'),
('Sumon Ali', 'sumon@rider.com', 'rider123');

INSERT INTO orders (customer_name, phone, address, note, payment, items, total, status, rider_id) VALUES
('Test Customer', '01711111111', 'Mirpur 10, Dhaka', '', 'Cash on Delivery', '2 x Beef Burger\n1 x Cold Drink\n', 600, 'Pending', NULL),
('Demo Customer', '01822222222', 'Dhanmondi 27, Dhaka', 'Call before coming', 'bKash', '1 x Chicken Biryani\n', 270, 'Delivered', 1);





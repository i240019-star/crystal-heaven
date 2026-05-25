-- Crystal Heaven Database Schema
CREATE DATABASE IF NOT EXISTS crystal_heaven CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crystal_heaven;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS designer_slots;
DROP TABLE IF EXISTS designs;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS designers;
DROP TABLE IF EXISTS users;

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(40) DEFAULT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','designer','customer') NOT NULL DEFAULT 'customer',
  status ENUM('active','suspended') NOT NULL DEFAULT 'active',
  designer_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE designers(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT DEFAULT NULL,
  name VARCHAR(120) NOT NULL,
  specialization VARCHAR(160) NOT NULL,
  avatar VARCHAR(8) NOT NULL,
  rating DECIMAL(2,1) DEFAULT 5.0,
  projects INT DEFAULT 0,
  experience INT DEFAULT 0,
  rate INT DEFAULT 10000,
  tags VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE designer_slots(
  id INT AUTO_INCREMENT PRIMARY KEY,
  designer_id INT NOT NULL,
  slot VARCHAR(20) NOT NULL,
  FOREIGN KEY (designer_id) REFERENCES designers(id) ON DELETE CASCADE
);

CREATE TABLE designs(
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  category VARCHAR(60) NOT NULL,
  category_slug VARCHAR(60) NOT NULL,
  room_type VARCHAR(60) NOT NULL,
  room_type_slug VARCHAR(60) NOT NULL,
  color_theme VARCHAR(40) NOT NULL,
  image_url TEXT NOT NULL,
  price_pkr INT NOT NULL,
  is_featured TINYINT(1) DEFAULT 0,
  is_trending TINYINT(1) DEFAULT 0,
  budget_range VARCHAR(40) DEFAULT '50k_100k',
  description TEXT,
  designer_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(60) NOT NULL,
  image_url TEXT NOT NULL,
  price_pkr INT NOT NULL,
  is_featured TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Per-visitor / per-user favorites & cart.
-- visitor_token identifies guests (cookie). user_id is set when logged in.
CREATE TABLE favorites(
  id INT AUTO_INCREMENT PRIMARY KEY,
  visitor_token VARCHAR(64) NOT NULL,
  user_id INT DEFAULT NULL,
  item_type ENUM('design','product') NOT NULL,
  item_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_fav (visitor_token, item_type, item_id)
);

CREATE TABLE cart_items(
  id INT AUTO_INCREMENT PRIMARY KEY,
  visitor_token VARCHAR(64) NOT NULL,
  user_id INT DEFAULT NULL,
  item_key VARCHAR(40) NOT NULL,        -- e.g. 'd5' or 'p3'
  item_type ENUM('design','product') NOT NULL,
  item_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  price INT NOT NULL,
  img TEXT,
  qty INT NOT NULL DEFAULT 1,
  UNIQUE KEY uniq_cart (visitor_token, item_key)
);

CREATE TABLE bookings(
  id INT AUTO_INCREMENT PRIMARY KEY,
  visitor_token VARCHAR(64) DEFAULT NULL,
  user_id INT DEFAULT NULL,
  user_name VARCHAR(120) NOT NULL,
  designer_id INT NOT NULL,
  booking_date DATE NOT NULL,
  slot VARCHAR(20) NOT NULL,
  service VARCHAR(160) NOT NULL,
  room_type VARCHAR(60) DEFAULT '',
  notes TEXT,
  status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
  amount INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============= SEED DATA =============
INSERT INTO designers(id,name,specialization,avatar,rating,projects,experience,rate,tags) VALUES
(1,'Ayesha Malik','Luxury & Classic','AM',4.9,47,8,15000,'Bedroom,Living Room,Luxury'),
(2,'Omar Farooq','Modern & Minimalist','OF',4.8,39,6,12000,'Kitchen,Bathroom,Modern'),
(3,'Sana Rizvi','Scandinavian & Pastel','SR',4.7,31,5,10000,'Nursery,Living Room,Pastel'),
(4,'Bilal Ahmed','Industrial & Dark','BA',4.6,25,4,9000,'Loft,Office,Industrial');

INSERT INTO designer_slots(designer_id,slot) VALUES
(1,'10:00 AM'),(1,'11:00 AM'),(1,'2:00 PM'),(1,'4:00 PM'),
(2,'9:00 AM'),(2,'12:00 PM'),(2,'3:00 PM'),(2,'5:00 PM'),
(3,'10:00 AM'),(3,'1:00 PM'),(3,'3:30 PM'),
(4,'11:00 AM'),(4,'2:00 PM'),(4,'4:30 PM');


INSERT INTO designs(id,title,category,category_slug,room_type,room_type_slug,color_theme,image_url,price_pkr,is_featured,is_trending,budget_range,description,designer_id) VALUES
(1,'Golden Serenity Bedroom','Luxury','luxury','Bedroom','bedroom','Neutral','https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600',185000,1,1,'100k_200k','A luxurious bedroom designed with gold accents, soft velvet textures, and warm ambient lighting.',1),
(2,'Minimalist White Haven','Minimalist','minimalist','Living Room','living_room','Neutral','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=600',72000,1,0,'50k_100k','Clean lines and pure white tones for a peaceful living space.',2),
(3,'Modern Urban Kitchen','Modern','modern','Kitchen','kitchen','Neutral','https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=600',145000,1,1,'100k_200k','Sleek cabinetry with integrated appliances for the modern home.',1),
(4,'Classic Marble Bathroom','Classic','classic','Bathroom','bathroom','Neutral','https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=600',95000,0,1,'50k_100k','Timeless marble surfaces with brushed brass fixtures.',3),
(5,'Scandinavian Living Room','Scandinavian','scandinavian','Living Room','living_room','Pastel','https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600',64000,1,1,'50k_100k','Warm wood tones with cozy textiles and natural light.',2),
(6,'Industrial Loft Bedroom','Industrial','industrial','Bedroom','bedroom','Dark','https://images.unsplash.com/photo-1540518614846-7eded433c457?w=600',88000,0,0,'50k_100k','Exposed brick and metal elements with warm Edison lighting.',3),
(7,'Pastel Dream Nursery','Minimalist','minimalist','Bedroom','bedroom','Pastel','https://images.unsplash.com/photo-1585036156171-384164a8c675?w=600',43000,0,1,'under_50k','Soft pink and mint tones for a gentle nurturing environment.',1),
(8,'Luxury Dark Living Room','Luxury','luxury','Living Room','living_room','Dark','https://images.unsplash.com/photo-1567767292278-a4f21aa2d36e?w=600',220000,1,1,'above_200k','Deep navy and charcoal with gold statement pieces.',2),
(9,'Classic Bedroom Suite','Classic','classic','Bedroom','bedroom','Neutral','https://images.unsplash.com/photo-1615873968403-89e068629265?w=600',130000,0,0,'100k_200k','A timeless bedroom suite with rich wood tones and plush textiles.',3);

INSERT INTO products(id,name,category,image_url,price_pkr,is_featured) VALUES
(1,'Velvet Accent Chair','Furniture','https://m.media-amazon.com/images/I/81UyKE04-yL.jpg',28000,1),
(2,'Crystal Chandelier','Lighting','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400',45000,1),
(3,'Marble Coffee Table','Furniture','https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400',35000,1),
(4,'Geometric Wall Mirror','Decor','https://images.unsplash.com/photo-1519710164239-da123dc03ef4?w=400',12500,0),
(5,'Linen Floor Cushion','Decor','https://images.unsplash.com/photo-1556228578-0d85b1a4d571?w=400',8500,0),
(6,'Herringbone Parquet','Flooring','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=400',3200,1),
(7,'Brass Floor Lamp','Lighting','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400',18000,0),
(8,'Woven Wool Rug','Textiles','https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?w=400',22000,1);

INSERT INTO bookings(user_name,designer_id,booking_date,slot,service,status,amount) VALUES
('Ali Khan',1,'2026-05-10','10:00 AM','Full Room Design','confirmed',15000),
('Sara Ahmed',2,'2026-05-12','9:00 AM','Consultation','pending',12000);

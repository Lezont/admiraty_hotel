-- Admiraty Hotel Database
DROP DATABASE IF EXISTS admiraty_hotel;
CREATE DATABASE admiraty_hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE admiraty_hotel;

-- users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(50),
  password VARCHAR(255) NOT NULL,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB;

-- admins
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(150),
  created_at DATETIME
) ENGINE=InnoDB;

-- rooms
CREATE TABLE rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  thumbnail VARCHAR(255),
  price DECIMAL(10,2) DEFAULT 0,
  availability TINYINT(1) DEFAULT 1,
  category VARCHAR(100),
  created_at DATETIME
) ENGINE=InnoDB;

-- room_images
CREATE TABLE room_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_id INT NOT NULL,
  image_path VARCHAR(255) NOT NULL,
  created_at DATETIME,
  FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- bookings
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  room_id INT NOT NULL,
  checkin_date DATE,
  checkout_date DATE,
  guests INT DEFAULT 1,
  status VARCHAR(50) DEFAULT 'pending',
  created_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- payments
CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  method VARCHAR(50),
  amount DECIMAL(10,2),
  reference VARCHAR(150),
  status VARCHAR(50),
  approved_by INT NULL,
  created_at DATETIME,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  FOREIGN KEY (approved_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- payment_approvals (audit log)
CREATE TABLE payment_approvals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  payment_id INT NOT NULL,
  admin_id INT NOT NULL,
  created_at DATETIME,
  FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE,
  FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- refunds
CREATE TABLE refunds (
  id INT AUTO_INCREMENT PRIMARY KEY,
  payment_id INT NOT NULL,
  booking_id INT NOT NULL,
  phone VARCHAR(100),
  admin_id INT,
  requested_at DATETIME,
  FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- testimonials
CREATE TABLE testimonials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  position VARCHAR(150),
  message TEXT,
  avatar VARCHAR(255),
  created_at DATETIME
) ENGINE=InnoDB;

-- contact_messages
CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  email VARCHAR(150),
  message TEXT,
  created_at DATETIME
) ENGINE=InnoDB;

-- newsletters
CREATE TABLE newsletters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL,
  created_at DATETIME
) ENGINE=InnoDB;

INSERT INTO admins (username,password,name,created_at) VALUES ('admin@gmail.com', '$2b$12$QdsscH/wDjr0V9Ot8auTAuezTWUMHgcZpO/o5zt5Hrfd1HkUwjUgC', 'Super Admin', NOW());

INSERT INTO users (name,email,phone,password,created_at) VALUES
('John Doe','john@example.com','+15551234567','$2y$10$KIX/3e7x1VvF7Qv1s0m7je5l8nQ9yZc6b3f5H6e7u8T9pQ2s3a4e',NOW());

INSERT INTO rooms (title,description,thumbnail,price,availability,category,created_at) VALUES
('Deluxe Suite','Spacious suite with sea view','assets/images/rooms/deluxe.jpg',250.00,1,'Suite',NOW()),
('Executive Room','Elegant room with modern amenities','assets/images/rooms/executive.jpg',180.00,1,'Executive',NOW()),
('Standard Room','Comfortable room great for business travelers','assets/images/rooms/standard.jpg',120.00,1,'Standard',NOW());

INSERT INTO room_images (room_id,image_path,created_at) VALUES
(1,'assets/images/rooms/deluxe_1.jpg',NOW()),
(1,'assets/images/rooms/deluxe_2.jpg',NOW()),
(2,'assets/images/rooms/executive_1.jpg',NOW()),
(3,'assets/images/rooms/standard_1.jpg',NOW());

INSERT INTO testimonials (name,position,message,avatar,created_at) VALUES
('Alice Smith','Travel Blogger','Wonderful stay and superb service','assets/images/avatars/alice.jpg',NOW()),
('Michael Brown','Entrepreneur','A truly luxurious experience','assets/images/avatars/michael.jpg',NOW());

INSERT INTO newsletters (email,created_at) VALUES
('newsletter@example.com',NOW());
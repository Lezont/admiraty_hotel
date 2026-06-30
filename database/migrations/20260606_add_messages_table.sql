-- Migration: add messages table
CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sender VARCHAR(50) NOT NULL, -- 'user' or 'admin'
  sender_id INT DEFAULT NULL, -- user_id or admin_id
  receiver VARCHAR(50) NOT NULL,
  receiver_id INT DEFAULT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

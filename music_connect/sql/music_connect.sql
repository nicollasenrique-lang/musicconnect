-- SQL schema for Music Connect (MySQL)
CREATE DATABASE IF NOT EXISTS music_connect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE music_connect;

-- users: artists, contractors, admins
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('artist','contractor','admin') DEFAULT 'artist',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- proposals (offers/ads created by contractors)
CREATE TABLE IF NOT EXISTS proposals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  date_event DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- evaluations (ratings)
CREATE TABLE IF NOT EXISTS evaluations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  proposal_id INT,
  user_id INT,
  rating TINYINT,
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE SET NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- events / agenda (basic)
CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  proposal_id INT,
  user_id INT,
  date_event DATETIME,
  status VARCHAR(40) DEFAULT 'scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE SET NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- seed admin user (password: admin123)
INSERT INTO users (name,email,password,role) VALUES ('Admin','admin@musicconnect.local', '$2y$10$z2W8r1GgY9O6bM5kQF9f8OaQkQ9cQk9QkQk9QkQk9QkQk9QkQk9Q', 'admin');
-- NOTE: Replace seeded hash with a real hash if needed. The above is a placeholder.

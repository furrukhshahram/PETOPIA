CREATE DATABASE IF NOT EXISTS petopia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE petopia;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(40) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pets (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 name VARCHAR(120) NOT NULL,
 category VARCHAR(40) NOT NULL,
 breed VARCHAR(120) NOT NULL,
 age VARCHAR(60) NOT NULL,
 gender ENUM('Male','Female','Unknown') NOT NULL DEFAULT 'Unknown',
 price DECIMAL(12,2) NOT NULL DEFAULT 0,
 location VARCHAR(150) NOT NULL,
 vaccination VARCHAR(60) NOT NULL DEFAULT 'Unknown',
 description TEXT NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_pet_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_pet_status_category(status,category),
 INDEX idx_pet_price(price)
) ENGINE=InnoDB;

CREATE TABLE pet_images (
 id INT AUTO_INCREMENT PRIMARY KEY,
 pet_id INT NOT NULL,
 image_path VARCHAR(255) NOT NULL,
 CONSTRAINT fk_image_pet FOREIGN KEY(pet_id) REFERENCES pets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE favourites (
 user_id INT NOT NULL,
 pet_id INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(user_id,pet_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(pet_id) REFERENCES pets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE inquiries (
 id INT AUTO_INCREMENT PRIMARY KEY,
 pet_id INT NOT NULL,
 sender_id INT NOT NULL,
 receiver_id INT NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(pet_id) REFERENCES pets(id) ON DELETE CASCADE,
 FOREIGN KEY(sender_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(receiver_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Create an account through register.php, then promote it to admin:
-- UPDATE users SET role='admin' WHERE email='your-email@example.com';

-- Sample approved listings (uses the first registered user as seller).
-- Register a user first, then run these statements:
-- INSERT INTO pets(user_id,name,category,breed,age,gender,price,location,vaccination,description,status)
-- SELECT id,'Buddy','Dogs','Labrador','1 year','Male',25000,'Bahawalpur','Vaccinated','Friendly, active and used to people.','approved' FROM users ORDER BY id LIMIT 1;
-- INSERT INTO pets(user_id,name,category,breed,age,gender,price,location,vaccination,description,status)
-- SELECT id,'Misty','Cats','Persian','7 months','Female',18000,'Bahawalpur','Unknown','Gentle kitten. Please meet and assess before adoption.','approved' FROM users ORDER BY id LIMIT 1;

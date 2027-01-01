CREATE DATABASE IF NOT EXISTS usj_boarding_new CHARACTER SET utf8mb4;
USE usj_boarding_new;
CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL,
 email VARCHAR(120) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL,
 role ENUM('student','owner','admin') NOT NULL DEFAULT 'student');
CREATE TABLE boardings(
 id INT AUTO_INCREMENT PRIMARY KEY, owner_id INT NOT NULL,
 title VARCHAR(120) NOT NULL, area VARCHAR(80) NOT NULL,
 price INT UNSIGNED NOT NULL, gender ENUM('male','female','any') NOT NULL,
 distance_km DECIMAL(4,1) NOT NULL, phone VARCHAR(15) NOT NULL,
 image_url VARCHAR(500), description TEXT NOT NULL,
 status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 FOREIGN KEY(owner_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE inquiries(
 id INT AUTO_INCREMENT PRIMARY KEY, boarding_id INT NOT NULL, student_id INT NOT NULL,
 message VARCHAR(500) NOT NULL, reply VARCHAR(500),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(boarding_id) REFERENCES boardings(id) ON DELETE CASCADE,
 FOREIGN KEY(student_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE IF NOT EXISTS reactions(
 boarding_id INT NOT NULL, user_id INT NOT NULL,
 type ENUM('like','love','dislike') NOT NULL,
 PRIMARY KEY(boarding_id,user_id),
 FOREIGN KEY(boarding_id) REFERENCES boardings(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);

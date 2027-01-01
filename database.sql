CREATE DATABASE cers2 CHARACTER SET utf8mb4;
USE cers2;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
 phone VARCHAR(20) NOT NULL, password VARCHAR(255) NOT NULL, role ENUM('admin','staff','customer') NOT NULL DEFAULT 'customer',
 active TINYINT NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE);
CREATE TABLE requests(id INT AUTO_INCREMENT PRIMARY KEY, customer_id INT NOT NULL, technician_id INT, category_id INT NOT NULL,
 problem TEXT NOT NULL, address VARCHAR(255) NOT NULL, map_link VARCHAR(500) NOT NULL, visit_at DATETIME NOT NULL,
 status ENUM('Pending','Assigned','In Progress','Rescheduled','Completed') NOT NULL DEFAULT 'Pending', note VARCHAR(255) NOT NULL DEFAULT '',
 FOREIGN KEY(customer_id) REFERENCES users(id), FOREIGN KEY(technician_id) REFERENCES users(id), FOREIGN KEY(category_id) REFERENCES categories(id));
CREATE TABLE feedback(id INT AUTO_INCREMENT PRIMARY KEY, request_id INT NOT NULL UNIQUE, rating TINYINT NOT NULL, comment VARCHAR(255) NOT NULL DEFAULT '',
 FOREIGN KEY(request_id) REFERENCES requests(id));
CREATE TABLE messages(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL, message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO categories(name) VALUES('Television'),('Washing machine'),('Refrigerator'),('Air conditioner'),('Microwave'),('Induction cooker');

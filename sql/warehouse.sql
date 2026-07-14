
CREATE DATABASE warehouse;
USE warehouse;
CREATE TABLE products(id INT AUTO_INCREMENT PRIMARY KEY,sku VARCHAR(50),product_name VARCHAR(100),barcode VARCHAR(100));
CREATE TABLE locations(id INT AUTO_INCREMENT PRIMARY KEY,aisle VARCHAR(10),rack VARCHAR(10),shelf VARCHAR(10),bin VARCHAR(10),capacity INT,used_capacity INT DEFAULT 0);
CREATE TABLE inventory(id INT AUTO_INCREMENT PRIMARY KEY,product_id INT,location_id INT,quantity INT);

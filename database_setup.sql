-- Create Database
CREATE DATABASE IF NOT EXISTS Hotel_Management_DB;
USE Hotel_Management_DB;

-- Create Guests Table
CREATE TABLE IF NOT EXISTS Guests_Tbl (
    guest_id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Rooms Table
CREATE TABLE IF NOT EXISTS Rooms_Tbl (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_type VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Reservation Table
CREATE TABLE IF NOT EXISTS Reservation_Tbl (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    guest_id INT NOT NULL,
    room_id INT NOT NULL,
    reservation_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (guest_id) REFERENCES Guests_Tbl(guest_id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES Rooms_Tbl(room_id) ON DELETE CASCADE
);

-- Sample Data for Guests
INSERT INTO Guests_Tbl (firstname, lastname) VALUES
('John', 'Doe'),
('Jane', 'Smith'),
('Robert', 'Johnson');

-- Sample Data for Rooms
INSERT INTO Rooms_Tbl (room_type, price) VALUES
('Single Room', 50.00),
('Double Room', 75.00),
('Suite Room', 150.00);

-- Sample Data for Reservations
INSERT INTO Reservation_Tbl (guest_id, room_id, reservation_date) VALUES
(1, 1, '2026-04-25'),
(2, 2, '2026-04-26');

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Hotel_Management_DB";

// First, connect without a database to create it if it doesn't exist
$temp_conn = new mysqli($servername, $username, $password);

if ($temp_conn->connect_error) {
    die("Connection failed: " . $temp_conn->connect_error);
}

// Create database if it doesn't exist
$temp_conn->query("CREATE DATABASE IF NOT EXISTS `$dbname`");
$temp_conn->close();

// Now connect to the specific database
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

// Create tables if they don't exist
$conn->query("
    CREATE TABLE IF NOT EXISTS Guests_Tbl (
        guest_id INT AUTO_INCREMENT PRIMARY KEY,
        firstname VARCHAR(100) NOT NULL,
        lastname VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$conn->query("
    CREATE TABLE IF NOT EXISTS Rooms_Tbl (
        room_id INT AUTO_INCREMENT PRIMARY KEY,
        room_type VARCHAR(100) NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$conn->query("
    CREATE TABLE IF NOT EXISTS Reservation_Tbl (
        reservation_id INT AUTO_INCREMENT PRIMARY KEY,
        guest_id INT NOT NULL,
        room_id INT NOT NULL,
        reservation_date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (guest_id) REFERENCES Guests_Tbl(guest_id) ON DELETE CASCADE,
        FOREIGN KEY (room_id) REFERENCES Rooms_Tbl(room_id) ON DELETE CASCADE
    )
");
?>

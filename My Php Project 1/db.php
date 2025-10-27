<?php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "user_info";

// Connect to MySQL
$conn = new mysqli($host, $user, $pass,);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }


// Create database
$sql = "CREATE DATABASE IF NOT EXISTS myDB";
    if ($conn->query($sql) === TRUE){
    } else {
        echo "Error creating database: " . $conn->error;
    }

$conn->select_db("myDB");

// Create users table
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT(6) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT 'default.png',
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

?>

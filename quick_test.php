<?php
$conn = new mysqli('localhost', 'root', '', 'canteen_x');
if ($conn->connect_error) die("Connection failed");

// Test insert
$sql = "INSERT INTO users (full_name, email, password) 
        VALUES ('Test Student', 'test@college.edu', '".password_hash('test123', PASSWORD_DEFAULT)."')";

if ($conn->query($sql)) {
    echo "✅ SUCCESS! Table created correctly!<br>";
    echo "Test user inserted successfully.";
} else {
    echo "❌ ERROR: " . $conn->error;
}

$conn->close();
?>
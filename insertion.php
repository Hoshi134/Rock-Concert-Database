<?php 
require_once 'dbConfig.php'; // Connects to the database

// SQL query to insert a new attendance record 
$sql = "INSERT INTO attendances (attendee_name, ticket_type, price) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);

// Executing with specific data 
if($stmt->execute(['Henry Arabaca', 'VIP', 5000.00])) {
    echo "Record inserted successfully!";
}
?>



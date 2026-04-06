<?php 
require_once 'dbConfig.php';

// SQL query to update a record
// We are changing the ticket type for the attendee with ID 1
$sql = "UPDATE attendances SET ticket_type = ? WHERE id = ?";
$stmt = $pdo->prepare($sql);

if($stmt->execute(['Platinum', 1])) { 
    echo "Record updated successfully!";
}
?>



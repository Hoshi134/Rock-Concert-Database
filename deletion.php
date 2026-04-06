<?php 
require_once 'dbConfig.php';

// SQL query to delete a record 
$sql = "DELETE FROM attendances WHERE id = ?";
$stmt = $pdo->prepare($sql);

// This deletes the record where the ID is 2 
if($stmt->execute([2])) {
    echo "Record deleted successfully!";
}
?>



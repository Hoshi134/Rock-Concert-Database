<?php
require_once 'dbConfig.php';

$stmt = $pdo->query("SELECT * FROM attendances");
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($results); // Displaying all attendance records
echo "</pre>";
?>




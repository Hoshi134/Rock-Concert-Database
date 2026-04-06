<?php
require_once 'dbConfig.php';

$stmt = $pdo->query("SELECT * FROM attendances WHERE id = 1");
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($row); // Displaying only the first record
echo "</pre>";
?>



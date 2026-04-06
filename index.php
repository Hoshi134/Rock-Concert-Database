<?php
// Include the database configuration file
require_once 'dbConfig.php';

// SQL query to select all records from the attendances table
// We use a simple SELECT query here 
$stmt = $pdo->query("SELECT * FROM attendances");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rock Concert Attendances</title>
    <style>
        table { width: 50%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Rock Concert Attendance List</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Attendee Name</th>
                <th>Ticket Type</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Loop through the result set and render each row in the HTML table 
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['attendee_name']; ?></td>
                    <td><?php echo $row['ticket_type']; ?></td>
                    <td><?php echo number_format($row['price'], 2); ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>




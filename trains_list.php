<?php
include "db.php";

$result = $conn->query("SELECT * FROM trains");
echo "<table border='1'><tr><th>ID</th><th>Train No</th><th>Name</th><th>Source</th><th>Destination</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['id']}</td><td>{$row['train_number']}</td><td>{$row['name']}</td><td>{$row['source']}</td><td>{$row['destination']}</td></tr>";
}
echo "</table>";
?>

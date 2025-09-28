<?php
<?php
include "db.php";

// Get all train IDs and total_seats
$result = $conn->query("SELECT id, total_seats FROM trains");
$trains = [];
while ($row = $result->fetch_assoc()) {
    $trains[] = $row;
}

// Set start date (today)
$start_date = date('Y-m-d');

for ($i = 0; $i < 7; $i++) {
    // Skip 3rd and 6th day (i = 2 and i = 5)
    if ($i == 2 || $i == 5) continue;
    $date = date('Y-m-d', strtotime("$start_date +$i days"));
    foreach ($trains as $train) {
        $stmt = $conn->prepare("INSERT INTO availability (train_id, travel_date, available_seats) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE available_seats=?");
        $stmt->bind_param("isii", $train['id'], $date, $train['total_seats'], $train['total_seats']);
        $stmt->execute();
        $stmt->close();
    }
}

echo "Availability seeded for all trains for the next 7 days (except 3rd and 6th day).";
?>
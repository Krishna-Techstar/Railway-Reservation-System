<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$train_id = $data['train_id'];
$date = $data['travel_date'];
$seats = $data['available_seats'];

$stmt = $conn->prepare("INSERT INTO availability (train_id, travel_date, available_seats) VALUES (?, ?, ?) 
                        ON DUPLICATE KEY UPDATE available_seats=?");
$stmt->bind_param("isii", $train_id, $date, $seats, $seats);

echo $stmt->execute() ? "Availability set" : "Error: " . $stmt->error;
?>

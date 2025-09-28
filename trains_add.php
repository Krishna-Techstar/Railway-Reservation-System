<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$train_number = $data['train_number'];
$name = $data['name'];
$source = $data['source'];
$destination = $data['destination'];
$departure = $data['departure_time'];
$arrival = $data['arrival_time'];
$seats = $data['total_seats'];

$stmt = $conn->prepare("INSERT INTO trains (train_number, name, source, destination, departure_time, arrival_time, total_seats) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssi", $train_number, $name, $source, $destination, $departure, $arrival, $seats);

echo $stmt->execute() ? "Train added successfully" : "Error: " . $stmt->error;
?>

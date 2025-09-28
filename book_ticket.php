<?php
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Login required";
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$train_id = $data['train_id'];
$date = $data['travel_date'];
$passengers = $data['passengers'];
$class = $data['class'];

$stmt = $conn->prepare("SELECT available_seats FROM availability WHERE train_id=? AND travel_date=?");
$stmt->bind_param("is", $train_id, $date);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($row['available_seats'] >= $passengers) {
        $conn->query("UPDATE availability SET available_seats=available_seats-$passengers WHERE train_id=$train_id AND travel_date='$date'");
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, train_id, travel_date, passengers, class) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisds", $_SESSION['user_id'], $train_id, $date, $passengers, $class);
        echo $stmt->execute() ? "Booking Confirmed!" : "Error booking";
    } else {
        echo "Not enough seats available";
    }
} else {
    echo "No availability found";
}
?>

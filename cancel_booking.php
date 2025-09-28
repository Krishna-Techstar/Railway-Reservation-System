<?php
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Login required";
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];

$stmt = $conn->prepare("UPDATE bookings SET status='CANCELLED' WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
echo $stmt->execute() ? "Booking cancelled" : "Error: " . $stmt->error;
?>

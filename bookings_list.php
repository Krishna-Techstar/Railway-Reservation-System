<?php
include "db.php";

if (!isset($_SESSION['user_id'])) {
    echo "Login required";
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT b.id, t.name, b.travel_date, b.passengers, b.class, b.status 
                        FROM bookings b 
                        JOIN trains t ON b.train_id=t.id 
                        WHERE b.user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<table border='1'><tr><th>ID</th><th>Train</th><th>Date</th><th>Passengers</th><th>Class</th><th>Status</th><th>Cancel</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['travel_date']}</td>
            <td>{$row['passengers']}</td>
            <td>{$row['class']}</td>
            <td>{$row['status']}</td>
            <td><button onclick=\"cancelBooking({$row['id']})\">Cancel</button></td>
          </tr>";
}
echo "</table>";
?>

<script>
async function cancelBooking(id) {
  const res = await fetch("cancel_booking.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id })
  });
  alert(await res.text());
}
</script>

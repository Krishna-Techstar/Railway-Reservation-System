<?php
include "db.php";

$source = $_GET['source'];
$destination = $_GET['destination'];
$date = $_GET['travel_date'];

$stmt = $conn->prepare("SELECT t.id, t.train_number, t.name, a.available_seats 
                        FROM trains t 
                        JOIN availability a ON t.id = a.train_id 
                        WHERE t.source=? AND t.destination=? AND a.travel_date=?");
$stmt->bind_param("sss", $source, $destination, $date);
$stmt->execute();
$result = $stmt->get_result();

echo "<table border='1'><tr><th>Train No</th><th>Name</th><th>Seats</th><th>Action</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['train_number']}</td>
            <td>{$row['name']}</td>
            <td>{$row['available_seats']}</td>
            <td><button onclick=\"bookTrain({$row['id']}, '{$date}')\">Book</button></td>
          </tr>";
}
echo "</table>";
?>

<script>
async function bookTrain(train_id, travel_date) {
  const passengers = prompt("Number of Passengers:");
  const res = await fetch("book_ticket.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ train_id, travel_date, passengers, class: "Sleeper" })
  });
  alert(await res.text());
}
</script>

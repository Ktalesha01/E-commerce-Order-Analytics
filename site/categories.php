<?php
header("Content-Type: application/json");

require "dbconnect.php";

$stmt = $conn->prepare("SELECT DISTINCT Category FROM Products ORDER BY Category ASC");
$stmt->execute();
$result = $stmt->get_result();

$categories = []; // Initialize as array

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Escape output to avoid XSS issues
        $categories[] = htmlspecialchars($row['Category']);
    }
}

$stmt->close();
$conn->close();

echo json_encode($categories);
?>

<?php
header("Content-Type: application/json");
require "dbconnect.php";

$dateFrom = $_GET['dateFrom'] ?? null;
$dateTo   = $_GET['dateTo'] ?? null;

// Base query: total payments per payment method
$sql = "
    SELECT PaymentMethod, IFNULL(SUM(Amount),0) AS totalAmount
    FROM Payments p
    JOIN Orders o ON p.OrderID = o.OrderID
    WHERE 1=1
";

$params = [];
$types = "";

if ($dateFrom) {
    $sql .= " AND o.OrderDate >= ? ";
    $params[] = $dateFrom . " 00:00:00";
    $types .= "s";
}
if ($dateTo) {
    $sql .= " AND o.OrderDate <= ? ";
    $params[] = $dateTo . " 23:59:59";
    $types .= "s";
}

$sql .= " GROUP BY PaymentMethod ORDER BY totalAmount DESC ";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$chartData = [
    "labels" => [],
    "data" => []
];

while ($row = $result->fetch_assoc()) {
    $chartData["labels"][] = $row["PaymentMethod"];
    $chartData["data"][] = (float)$row["totalAmount"];
}

$stmt->close();
$conn->close();

echo json_encode($chartData);
?>

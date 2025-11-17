<?php
header("Content-Type: application/json");
require "dbconnect.php";

$dateFrom = $_GET['dateFrom'] ?? null;
$dateTo   = $_GET['dateTo'] ?? null;
$status   = $_GET['status'] ?? null;

// Base query: total orders per category
$sql = "
    SELECT pr.Category, IFNULL(SUM(od.Quantity * od.Price), 0) AS totalSales
    FROM OrderDetails od
    JOIN Orders o ON od.OrderID = o.OrderID
    JOIN Products pr ON od.ProductID = pr.ProductID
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
if ($status && $status !== 'default') {
    $sql .= " AND o.Status = ? ";
    $params[] = $status;
    $types .= "s";
}

$sql .= " GROUP BY pr.Category ORDER BY totalSales DESC ";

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
    $chartData["labels"][] = $row["Category"];
    $chartData["data"][] = (float)$row["totalSales"];
}

$stmt->close();
$conn->close();

echo json_encode($chartData);
?>

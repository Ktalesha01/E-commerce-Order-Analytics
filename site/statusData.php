<?php
header("Content-Type: application/json");
require "dbconnect.php";

$dateFrom = $_GET['dateFrom'] ?? null;
$dateTo   = $_GET['dateTo'] ?? null;
$category = $_GET['category'] ?? null;

// Count orders per status dynamically
$sql = "
    SELECT o.Status, COUNT(*) AS orderCount
    FROM Orders o
    LEFT JOIN OrderDetails od ON o.OrderID = od.OrderID
    LEFT JOIN Products pr ON od.ProductID = pr.ProductID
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
if ($category && $category !== 'default') {
    $sql .= " AND pr.Category = ? ";
    $params[] = $category;
    $types .= "s";
}

$sql .= " GROUP BY o.Status ORDER BY o.Status ASC ";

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

// Push all statuses dynamically
while ($row = $result->fetch_assoc()) {
    $chartData["labels"][] = $row["Status"];
    $chartData["data"][] = (int)$row["orderCount"];
}

$stmt->close();
$conn->close();

echo json_encode($chartData);
?>

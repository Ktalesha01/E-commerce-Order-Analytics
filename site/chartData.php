<?php
header("Content-Type: application/json");
require "dbconnect.php";

$dateFrom = $_GET['dateFrom'] ?? null;
$dateTo   = $_GET['dateTo'] ?? null;
$category = $_GET['category'] ?? null;
$status   = $_GET['status'] ?? null;

// Build query with joins
$sql = "
    SELECT 
        DATE_FORMAT(o.OrderDate, '%b %Y') AS month,
        IFNULL(SUM(p.Amount),0) AS revenue
    FROM Orders o
    LEFT JOIN Payments p ON o.OrderID = p.OrderID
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
if ($status && $status !== 'default') {
    $sql .= " AND o.Status = ? ";
    $params[] = $status;
    $types .= "s";
}

$sql .= " GROUP BY month ORDER BY MIN(o.OrderDate) ASC ";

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
    $chartData["labels"][] = $row["month"];
    $chartData["data"][] = (float)$row["revenue"];
}

$stmt->close();
$conn->close();

echo json_encode($chartData);
?>

<?php
header("Content-Type: application/json");
require "dbconnect.php";

// Get filters from request
$dateFrom = isset($_GET['dateFrom']) ? $_GET['dateFrom'] : null;
$dateTo   = isset($_GET['dateTo'])   ? $_GET['dateTo']   : null;
$category = isset($_GET['category']) && $_GET['category'] !== "default" ? $_GET['category'] : null;
$status   = isset($_GET['status'])   && $_GET['status']   !== "default" ? $_GET['status'] : null;

// Base query for stats
$sql = "
    SELECT 
        IFNULL(SUM(p.Amount),0) AS totalRevenue,
        COUNT(DISTINCT o.OrderID) AS totalOrders,
        IFNULL(SUM(p.Amount) / NULLIF(COUNT(DISTINCT o.OrderID),0),0) AS avgOrderValue,
        COUNT(DISTINCT o.CustomerID) AS totalCustomers
    FROM Orders o
    LEFT JOIN Payments p ON o.OrderID = p.OrderID
    LEFT JOIN OrderDetails od ON o.OrderID = od.OrderID
    LEFT JOIN Products pr ON od.ProductID = pr.ProductID
    WHERE 1=1
";

// Parameters
$params = [];
$types  = "";

// Apply filters dynamically
if ($dateFrom) {
    $sql .= " AND o.OrderDate >= ? ";
    $params[] = $dateFrom . " 00:00:00";
    $types   .= "s";
}
if ($dateTo) {
    $sql .= " AND o.OrderDate <= ? ";
    $params[] = $dateTo . " 23:59:59";
    $types   .= "s";
}
if ($category) {
    $sql .= " AND pr.Category = ? ";
    $params[] = $category;
    $types   .= "s";
}
if ($status) {
    $sql .= " AND o.Status = ? ";
    $params[] = $status;
    $types   .= "s";
}

// Prepare & execute
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$stats = [
    "totalRevenue"   => 0,
    "totalOrders"    => 0,
    "avgOrderValue"  => 0,
    "totalCustomers" => 0
];

if ($row = $result->fetch_assoc()) {
    $stats["totalRevenue"]   = round((float)$row["totalRevenue"],2);
    $stats["totalOrders"]    = (int)$row["totalOrders"];
    $stats["avgOrderValue"]  = round((float)$row["avgOrderValue"],2);
    $stats["totalCustomers"] = (int)$row["totalCustomers"];
}

$stmt->close();
$conn->close();

echo json_encode($stats);
?>

<?php
header("Content-Type: application/json");
require "dbconnect.php";

$dateFrom = $_GET['dateFrom'] ?? null;
$dateTo   = $_GET['dateTo'] ?? null;
$category = $_GET['category'] ?? null;

// Fetch top-selling products
$sql = "
    SELECT pr.ProductName, SUM(od.Quantity) AS sold, SUM(od.Quantity * od.Price) AS revenue,
           IFNULL(AVG(r.Rating),0) AS rating
    FROM OrderDetails od
    JOIN Orders o ON od.OrderID = o.OrderID
    JOIN Products pr ON od.ProductID = pr.ProductID
    LEFT JOIN Reviews r ON pr.ProductID = r.ProductID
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

$sql .= " GROUP BY pr.ProductID ORDER BY sold DESC LIMIT 10";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = [
        "name" => $row["ProductName"],
        "sold" => (int)$row["sold"],
        "revenue" => round((float)$row["revenue"],2),
        "rating" => round((float)$row["rating"], 2)
    ];
}

$stmt->close();
$conn->close();

echo json_encode($products);
?>

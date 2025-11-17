<?php
header("Content-Type: application/json");
require "dbconnect.php";

$dateFrom = $_GET['dateFrom'] ?? null;
$dateTo   = $_GET['dateTo'] ?? null;

// Fetch top customers
$sql = "
    SELECT c.Name, SUM(o.TotalAmount) AS spent, COUNT(o.OrderID) AS orders, c.JoinDate
    FROM Customers c
    JOIN Orders o ON c.CustomerID = o.CustomerID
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

$sql .= " GROUP BY c.CustomerID ORDER BY spent DESC LIMIT 10";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$customers = [];
while ($row = $result->fetch_assoc()) {
    $customers[] = [
        "name" => $row["Name"],
        "spent" => round((float)$row["spent"],2),
        "orders" => (int)$row["orders"],
        "joinDate" => $row["JoinDate"]
    ];
}

$stmt->close();
$conn->close();

echo json_encode($customers);
?>

<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost", "root", "", "ecommerceDB");
if (!$conn) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$sql = "SELECT * FROM Product ORDER BY category, productName";
$result = mysqli_query($conn, $sql);
if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Query failed"]);
    mysqli_close($conn);
    exit;
}

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);
mysqli_close($conn);
exit;
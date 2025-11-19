<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Database connection
$mysqli = new mysqli("localhost", "root", "", "bsucart");
if ($mysqli->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $mysqli->connect_error]));
}

// Initialize final response array
$response = [];

// 1. Top 5 Products by Quantity Sold
$sql = "
    SELECT 
    p.product_name AS product_name,
    SUM(oi.quantity) AS total_sold
FROM order_items oi
JOIN product p ON oi.product_id = p.product_id
JOIN orders o ON oi.order_id = o.order_id
WHERE o.order_status = 'COMPLETED'
GROUP BY oi.product_id
ORDER BY total_sold DESC
LIMIT 5
";
$result = $mysqli->query($sql);
if (!$result) {
    die(json_encode(["error" => $mysqli->error]));
}

$top_products = ["labels" => [], "data" => []];
while ($row = $result->fetch_assoc()) {
    $top_products["labels"][] = $row['product_name'];
    $top_products["data"][] = (int)$row['total_sold'];
}
$response["top_products"] = $top_products;

// 2. Sales Per Category
$sql = "
    SELECT 
        c.category_name AS category_name,
        SUM(oi.quantity * oi.price) AS total_sales
    FROM order_items oi
    JOIN product p ON oi.product_id = p.product_id
    JOIN category c ON p.category_id = c.category_id
    JOIN orders o ON oi.order_id = o.order_id
    WHERE o.order_status = 'COMPLETED'
    GROUP BY c.category_id
";
$result = $mysqli->query($sql);

$sales_per_category = ["labels" => [], "data" => []];
while ($row = $result->fetch_assoc()) {
    $sales_per_category["labels"][] = $row['category_name'];
    $sales_per_category["data"][] = (float)$row['total_sales'];
}
$response["sales_per_category"] = $sales_per_category;

// 3. Weekly Sales
$sql = "
    SELECT
        week_number,
        weekly_sales
    FROM (
        SELECT
            YEARWEEK(o.created_at, 1) AS yearweek,
            DENSE_RANK() OVER (ORDER BY YEARWEEK(o.created_at, 1)) AS week_number,
            SUM(oi.quantity * oi.price) AS weekly_sales
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        WHERE o.order_status = 'COMPLETED'
        GROUP BY YEARWEEK(o.created_at, 1)
    ) AS ranked_weeks
    ORDER BY week_number;
";

$result = $mysqli->query($sql);

$weekly_sales = ["labels" => [], "data" => []];
while ($row = $result->fetch_assoc()) {
    $weekly_sales["labels"][] = 'Week ' . $row['week_number'];
    $weekly_sales["data"][] = (float)$row['weekly_sales'];
}

$response["weekly_sales"] = $weekly_sales;

// Output the consolidated JSON
echo json_encode($response);
?>
<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "../db_connect.php";

$category = isset($_GET["category"]) ? trim($_GET["category"]) : "all";
$allowed = array("all", "starters", "mains", "desserts", "drinks");

if (!in_array($category, $allowed, true)) {
    http_response_code(400);
    echo json_encode(array(
        "success" => false,
        "message" => "Invalid menu category requested."
    ));
    exit;
}

if ($category === "all") {
    $result = $conn->query("SELECT id, name, category, price, calories, description, image_path, badge_tag FROM menu_items ORDER BY id ASC");
} else {
    $stmt = $conn->prepare("SELECT id, name, category, price, calories, description, image_path, badge_tag FROM menu_items WHERE category = ? ORDER BY id ASC");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
}

$items = array();
while ($row = $result->fetch_assoc()) {
    $row["id"] = (int)$row["id"];
    $row["price"] = (float)$row["price"];
    $row["calories"] = (int)$row["calories"];
    $items[] = $row;
}

echo json_encode(array(
    "success" => true,
    "category" => $category,
    "count" => count($items),
    "items" => $items
));
?>

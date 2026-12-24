<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "../db_connect.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Invalid JSON request payload."));
    exit;
}

$orderType = isset($data["order_type"]) ? trim($data["order_type"]) : "Online Menu";
$orderMethod = isset($data["order_method"]) ? trim($data["order_method"]) : "";
$customerName = isset($data["customer_name"]) ? trim($data["customer_name"]) : "";
$customerPhone = isset($data["customer_phone"]) ? trim($data["customer_phone"]) : "";
$deliveryAddress = isset($data["delivery_address"]) ? trim($data["delivery_address"]) : "";
$itemsSummary = isset($data["items_summary"]) ? trim($data["items_summary"]) : "";
$promoCode = isset($data["promo_code"]) ? strtoupper(trim($data["promo_code"])) : "";
$totalPrice = isset($data["total_price"]) ? (float)$data["total_price"] : 0;

$errors = array();

// Server-side RegExp Validation
if (!preg_match("/^[A-Za-z\s'-]{3,50}$/", $customerName)) {
    $errors[] = "Full Name must be 3-50 English letters and spaces only.";
}

if (!preg_match("/^01[0125][0-9]{8}$/", $customerPhone)) {
    $errors[] = "Mobile Phone must be a valid 11-digit Egyptian number (e.g., 01001234567).";
}

if (!in_array($orderMethod, array("Delivery", "Takeaway"), true)) {
    $errors[] = "Invalid order method selected.";
}

if ($orderMethod === "Delivery" && !preg_match("/^[A-Za-z0-9\s,.-]{5,120}$/", $deliveryAddress)) {
    $errors[] = "Delivery Address must be 5-120 valid characters (street, building, area).";
}

if ($itemsSummary === "" || $totalPrice <= 0) {
    $errors[] = "Your order basket cannot be empty.";
}

if ($promoCode !== "" && !preg_match("/^FLAVOR-(10|15|20)$/", $promoCode)) {
    $promoCode = "";
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(array(
        "success" => false,
        "message" => implode(" ", $errors),
        "errors" => $errors
    ));
    exit;
}

if ($orderMethod === "Takeaway") {
    $deliveryAddress = "Pickup from Gleem Bay Branch";
}

$orderRef = "FT-" . random_int(1000, 9999);
$promoDb = ($promoCode !== "") ? $promoCode : null;

$stmt = $conn->prepare("INSERT INTO orders (order_ref, order_type, order_method, customer_name, customer_phone, delivery_address, items_summary, promo_code, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssd", $orderRef, $orderType, $orderMethod, $customerName, $customerPhone, $deliveryAddress, $itemsSummary, $promoDb, $totalPrice);

if ($stmt->execute()) {
    echo json_encode(array(
        "success" => true,
        "order_ref" => $orderRef,
        "customer_name" => htmlspecialchars($customerName, ENT_QUOTES, "UTF-8"),
        "customer_phone" => htmlspecialchars($customerPhone, ENT_QUOTES, "UTF-8"),
        "order_method" => $orderMethod,
        "delivery_address" => htmlspecialchars($deliveryAddress, ENT_QUOTES, "UTF-8"),
        "items_summary" => htmlspecialchars($itemsSummary, ENT_QUOTES, "UTF-8"),
        "total_price" => $totalPrice,
        "message" => "Order saved successfully to Flavor Town database!"
    ));
} else {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Database error while saving order."));
}
$stmt->close();
?>

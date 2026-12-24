<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "../db_connect.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$code = isset($data["code"]) ? strtoupper(trim($data["code"])) : "";
$subtotal = isset($data["subtotal"]) ? (float)$data["subtotal"] : 0;

if (!preg_match("/^FLAVOR-(10|15|20)$/", $code)) {
    echo json_encode(array(
        "success" => false,
        "message" => "Invalid promo format. Expected format: FLAVOR-10, FLAVOR-15, or FLAVOR-20."
    ));
    exit;
}

$stmt = $conn->prepare("SELECT code, discount_percent, min_order, description FROM promo_codes WHERE code = ?");
$stmt->bind_param("s", $code);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
    $discountPercent = (int)$row["discount_percent"];
    $minOrder = (float)$row["min_order"];
    $discountAmount = 0;

    if ($subtotal >= $minOrder) {
        $discountAmount = round($subtotal * ($discountPercent / 100));
        $msg = "Code " . $row["code"] . " applied! You saved " . $discountAmount . " EGP.";
    } else {
        $missing = $minOrder - $subtotal;
        $msg = "Code " . $row["code"] . " requires " . $minOrder . " EGP minimum. Add " . $missing . " EGP more.";
    }

    echo json_encode(array(
        "success" => true,
        "code" => $row["code"],
        "discount_percent" => $discountPercent,
        "min_order" => $minOrder,
        "discount_amount" => $discountAmount,
        "message" => $msg
    ));
} else {
    echo json_encode(array(
        "success" => false,
        "message" => "Promo code not found in our system."
    ));
}
?>

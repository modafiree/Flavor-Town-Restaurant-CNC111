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

$reviewerName = isset($data["reviewer_name"]) ? trim($data["reviewer_name"]) : "";
$rating = isset($data["rating"]) ? (int)$data["rating"] : 0;
$reviewText = isset($data["review_text"]) ? trim($data["review_text"]) : "";

$errors = array();

if (!preg_match("/^[A-Za-z\s'-]{3,50}$/", $reviewerName)) {
    $errors[] = "Your Name must be 3-50 English letters and spaces only.";
}

if ($rating < 1 || $rating > 5) {
    $errors[] = "Rating must be between 1 and 5 stars.";
}

if (strlen($reviewText) < 5 || strlen($reviewText) > 500) {
    $errors[] = "Review text must be between 5 and 500 characters.";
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

$stmt = $conn->prepare("INSERT INTO reviews (reviewer_name, rating, review_text) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $reviewerName, $rating, $reviewText);

if ($stmt->execute()) {
    echo json_encode(array(
        "success" => true,
        "review" => array(
            "id" => $stmt->insert_id,
            "reviewer_name" => htmlspecialchars($reviewerName, ENT_QUOTES, "UTF-8"),
            "rating" => $rating,
            "review_text" => htmlspecialchars($reviewText, ENT_QUOTES, "UTF-8")
        ),
        "message" => "Review saved to database!"
    ));
} else {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Database error while saving review."));
}
$stmt->close();
?>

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

$guestName = isset($data["guest_name"]) ? trim($data["guest_name"]) : "";
$guestPhone = isset($data["guest_phone"]) ? trim($data["guest_phone"]) : "";
$visitDate = isset($data["visit_date"]) ? trim($data["visit_date"]) : "";
$visitTime = isset($data["visit_time"]) ? trim($data["visit_time"]) : "";
$guestsCount = isset($data["guests_count"]) ? trim((string)$data["guests_count"]) : "";
$seatingArea = isset($data["seating_area"]) ? trim($data["seating_area"]) : "";
$specialNotes = isset($data["special_notes"]) ? trim($data["special_notes"]) : "";

$errors = array();

// Server-side RegExp Validation
if (!preg_match("/^[A-Za-z\s'-]{3,50}$/", $guestName)) {
    $errors[] = "Full Name must be 3-50 English letters and spaces only.";
}

if (!preg_match("/^01[0125][0-9]{8}$/", $guestPhone)) {
    $errors[] = "Phone Number must be a valid 11-digit Egyptian number (e.g., 01001234567).";
}

if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $visitDate)) {
    $errors[] = "Visit Date must follow YYYY-MM-DD format.";
} elseif ($visitDate < date("Y-m-d")) {
    $errors[] = "Visit Date cannot be in the past.";
}

if (!preg_match("/^([01]\d|2[0-3]):[0-5]\d$/", $visitTime)) {
    $errors[] = "Preferred Time must be a valid 24-hour time (HH:MM).";
}

if (!preg_match("/^([1-9]|[1-4][0-9]|50)$/", $guestsCount)) {
    $errors[] = "Number of Guests must be between 1 and 50.";
}

$allowedAreas = array("Sea-View Terrace", "Main Grill Lounge", "Quiet Family Corner");
if (!in_array($seatingArea, $allowedAreas, true)) {
    $errors[] = "Invalid seating preference selected.";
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

$bookingRef = "FT-TBL-" . random_int(1000, 9999);
$guestsInt = (int)$guestsCount;
$notesDb = ($specialNotes !== "") ? $specialNotes : null;

$stmt = $conn->prepare("INSERT INTO reservations (booking_ref, guest_name, guest_phone, visit_date, visit_time, guests_count, seating_area, special_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssiss", $bookingRef, $guestName, $guestPhone, $visitDate, $visitTime, $guestsInt, $seatingArea, $notesDb);

if ($stmt->execute()) {
    echo json_encode(array(
        "success" => true,
        "booking_ref" => $bookingRef,
        "guest_name" => htmlspecialchars($guestName, ENT_QUOTES, "UTF-8"),
        "guests_count" => $guestsInt,
        "seating_area" => htmlspecialchars($seatingArea, ENT_QUOTES, "UTF-8"),
        "visit_date" => $visitDate,
        "visit_time" => $visitTime,
        "message" => "Table reservation confirmed and saved to database!"
    ));
} else {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Database error while saving reservation."));
}
$stmt->close();
?>

<?php
// reserve.php - receives the reservation form, checks it again and saves it to MySQL.

$homePage = "../html/index.html";

// Send the user back to the home page with a message
function goBack($query)
{
    global $homePage;
    header("Location: " . $homePage . "?" . http_build_query($query) . "#reservation");
    exit;
}

// Only accept the form when it is submitted (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . $homePage);
    exit;
}

// 1. Collect the form data
$name     = trim($_POST["name"] ?? "");
$email    = trim($_POST["email"] ?? "");
$phone    = preg_replace("/[\s-]/", "", $_POST["phone"] ?? "");
$date     = trim($_POST["date"] ?? "");
$guests   = trim($_POST["guests"] ?? "");
$meal     = trim($_POST["meal"] ?? "");
$requests = trim($_POST["requests"] ?? "");

// 2. Check the data again on the server
// (JavaScript can be switched off, so PHP must also validate)
$errors = [];

if (!preg_match("/^[A-Za-z' -]{3,60}$/", $name)) {
    $errors[] = "a valid full name";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "a valid email address";
}
if (!preg_match("/^(07|01)\d{8}$/", $phone) && !preg_match("/^\+254(7|1)\d{8}$/", $phone)) {
    $errors[] = "a valid Kenyan phone number";
}
$dateCheck = DateTime::createFromFormat("Y-m-d", $date);
if (!$dateCheck || $dateCheck->format("Y-m-d") !== $date || $date < date("Y-m-d")) {
    $errors[] = "a reservation date from today onwards";
}
if (!ctype_digit($guests) || (int)$guests < 1 || (int)$guests > 30) {
    $errors[] = "number of guests between 1 and 30";
}
$allowedMeals = ["", "Nyama Choma", "Ugali & Beef", "Chicken Pilau", "Chapati & Beans", "Family Weekend Combo", "Other"];
if (!in_array($meal, $allowedMeals, true)) {
    $errors[] = "a meal from the list";
}
if (strlen($requests) > 500) {
    $errors[] = "special requests under 500 characters";
}

if (count($errors) > 0) {
    goBack([
        "status" => "error",
        "msg" => "Please provide " . implode(", ", $errors) . "."
    ]);
}

// 3. Save to the database
require "db_connect.php";

// Prepared statement keeps the database safe from SQL injection
$sql = "INSERT INTO reservations (full_name, email, phone, reservation_date, guests, meal, special_requests)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    goBack(["status" => "error", "msg" => "Sorry, the reservations table was not found. Please import the database file."]);
}

$guestsNumber = (int)$guests;
$mealValue = ($meal === "") ? null : $meal;
$stmt->bind_param("ssssiss", $name, $email, $phone, $date, $guestsNumber, $mealValue, $requests);

if ($stmt->execute()) {
    // Reservation number e.g. MNK-0001 made from the new row id
    $reference = "MNK-" . str_pad($stmt->insert_id, 4, "0", STR_PAD_LEFT);
    $firstName = explode(" ", $name)[0];

    $stmt->close();
    $conn->close();

    goBack(["status" => "success", "ref" => $reference, "name" => $firstName]);
} else {
    $stmt->close();
    $conn->close();
    goBack(["status" => "error", "msg" => "Sorry, your reservation could not be saved. Please try again."]);
}
?>

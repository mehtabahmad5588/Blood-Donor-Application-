<?php

session_start();

require_once "db.php";

require_once "functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: index.php");
    exit;

}

$id = (int) ($_POST["id"] ?? 0);

$name = trim($_POST["name"] ?? "");

$blood = $_POST["blood_group"] ?? "";

$phone = trim($_POST["phone"] ?? "");

$city = trim($_POST["city"] ?? "");

$date = $_POST["last_donation"] ?? "";

// Validate submitted data
$error = validateDonor(
    $name,
    $blood,
    $phone,
    $city,
    $date
);

if ($error !== "") {

    $_SESSION["error"] = $error;

    $location = $id > 0
        ? "index.php?edit=" . $id
        : "index.php";

    header("Location: " . $location);

    exit;

}

// Update existing donor
if ($id > 0) {

    $sql = "UPDATE donors SET
            name=?,
            blood_group=?,
            phone=?,
            city=?,
            last_donation=?
            WHERE id=?";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        $name,
        $blood,
        $phone,
        $city,
        $date,
        $id
    ]);

    $_SESSION["success"] = "Donor updated successfully";

}

// Insert new donor
else {

    $sql = "INSERT INTO donors
            (name, blood_group, phone, city, last_donation)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        $name,
        $blood,
        $phone,
        $city,
        $date
    ]);

    $_SESSION["success"] = "Donor added successfully";

}

header("Location: index.php");

exit;
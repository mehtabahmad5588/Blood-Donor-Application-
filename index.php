<?php

session_start();

require_once "db.php";

require_once "functions.php";

$id = 0;
$name = "";
$blood = "";
$phone = "";
$city = "";
$date = "";

$error = $_SESSION["error"] ?? "";
$success = $_SESSION["success"] ?? "";

unset($_SESSION["error"]);
unset($_SESSION["success"]);

// Load record for editing
if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $db->prepare(
        "SELECT * FROM donors WHERE id=?"
    );

    $stmt->execute([$id]);

    $row = $stmt->fetch();

    if ($row) {

        $name = $row["name"];
        $blood = $row["blood_group"];
        $phone = $row["phone"];
        $city = $row["city"];
        $date = $row["last_donation"];

    } else {

        $id = 0;

    }

}

// Display all donors
$rows = $db->query(
    "SELECT * FROM donors ORDER BY id DESC"
)->fetchAll();

include "header.php";

?>

<main>

    <?php if ($success !== ""): ?>

        <div class="success" role="status">

            <?= h($success) ?>

        </div>

    <?php endif; ?>

    <?php if ($error !== ""): ?>

        <div class="error" role="alert">

            <?= h($error) ?>

        </div>

    <?php endif; ?>

    <?php include "form.php"; ?>

    <<?php include __DIR__ . "/donor_table.php"; ?>

</main>

<?php include "footer.php"; ?>
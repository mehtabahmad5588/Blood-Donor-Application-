<?php

session_start();

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int) ($_POST["id"] ?? 0);

    if ($id > 0) {

        $stmt = $db->prepare(
            "DELETE FROM donors WHERE id=?"
        );

        $stmt->execute([$id]);

        $_SESSION["success"] = "Donor deleted successfully";

    }

}

header("Location: index.php");

exit;
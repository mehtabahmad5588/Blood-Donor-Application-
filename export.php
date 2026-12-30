<?php

require_once "db.php";

require_once "functions.php";

$rows = $db->query(
    "SELECT * FROM donors ORDER BY id DESC"
)->fetchAll();

header("Content-Type: text/csv; charset=UTF-8");

header(
    "Content-Disposition: attachment; filename=Mehtab_Ahmad_Donors.csv"
);

$file = fopen("php://output", "w");

fwrite($file, "\xEF\xBB\xBF");

fputcsv($file, [
    "ID",
    "Name",
    "Blood Group",
    "Phone",
    "City",
    "Last Donation",
    "Status"
], ",", '"', "");

foreach ($rows as $r) {

    $data = [
        $r["id"],
        $r["name"],
        $r["blood_group"],
        $r["phone"],
        $r["city"],
        $r["last_donation"],
        statusText($r["last_donation"])
    ];

    foreach ($data as $key => $value) {

        if (preg_match('/^\s*[=+@-]/', (string)$value)) {

            $data[$key] = "'" . $value;

        }

    }

    fputcsv($file, $data, ",", '"', "");

}

fclose($file);

exit;
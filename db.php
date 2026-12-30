<?php

date_default_timezone_set("Asia/Karachi");

$db = new PDO(
    "mysql:host=localhost;dbname=donor_lab;charset=utf8mb4",
    "root",
    ""
);

$db->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);

$db->setAttribute(
    PDO::ATTR_DEFAULT_FETCH_MODE,
    PDO::FETCH_ASSOC
);
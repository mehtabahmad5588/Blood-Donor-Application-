<?php

$groups = [
    "A+", "A-", "B+", "B-",
    "AB+", "AB-", "O+", "O-"
];

$today = date("Y-m-d");

// Escape HTML output
function h($value) {

    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        "UTF-8"
    );

}

// Calculate eligibility
function statusText($date) {

    $last = new DateTime($date);

    $today = new DateTime("today");

    $days = $last->diff($today)->days;

    if ($days >= 90) {

        return "Eligible";

    }

    $remaining = 90 - $days;

    return $remaining . " days left";

}

// Server-side validation
function validateDonor($name, $blood, $phone, $city, $date) {

    global $groups;

    if ($name === "") {

        return "Name is required";

    }

    if (!in_array($blood, $groups, true)) {

        return "Select a valid blood group";

    }

    if (!preg_match('/^03[0-9]{9}$/D', $phone)) {

        return "Phone must contain 11 digits starting with 03";

    }

    if ($city === "") {

        return "City is required";

    }

    $checkDate = DateTime::createFromFormat(
        "!Y-m-d",
        $date
    );

    if (!$checkDate ||
        $checkDate->format("Y-m-d") !== $date ||
        $date < "1000-01-01" ||
        $date > date("Y-m-d")) {

        return "Enter a valid donation date. Future dates are not allowed";

    }

    return "";

}
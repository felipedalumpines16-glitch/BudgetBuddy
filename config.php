<?php
session_start();

$usersFile = "data/users.json";
$transactionsFile = "data/transactions.csv";

if (!file_exists($usersFile)) {
    file_put_contents($usersFile, "[]");
}
if (!file_exists($transactionsFile)) {
    $file = fopen($transactionsFile, "w");
    fputcsv($file, ["id", "user", "type", "category", "description", "amount", "date"]);
    fclose($file);
}

function getUsers() {
    global $usersFile;
    $users = json_decode(file_get_contents($usersFile), true);
    return is_array($users) ? $users : [];
}

function getRecords() {
    global $transactionsFile;
    $records = [];
    $file = fopen($transactionsFile, "r");

    if ($file) {
        fgetcsv($file); // Skip the heading row.
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) == 7) {
                $records[] = $row;
            }
        }
        fclose($file);
    }
    return $records;
}

function saveRecords($records) {
    global $transactionsFile;
    $file = fopen($transactionsFile, "w");
    fputcsv($file, ["id", "user", "type", "category", "description", "amount", "date"]);

    foreach ($records as $row) {
        fputcsv($file, $row);
    }
    fclose($file);
}

function peso($amount) {
    return "₱" . number_format((float)$amount, 2);
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function loginRequired() {
    if (!isset($_SESSION["user"])) {
        header("Location: login.php");
        exit;
    }
}
?>

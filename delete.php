<?php
require "config.php";
loginRequired();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"] ?? "";
    $records = getRecords();
    $newRecords = [];

    foreach ($records as $row) {
        if (!($row[0] == $id && $row[1] == $_SESSION["user"])) {
            $newRecords[] = $row;
        }
    }

    saveRecords($newRecords);
}
header("Location: records.php");
exit;
?>

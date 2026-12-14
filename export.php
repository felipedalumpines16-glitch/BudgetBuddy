<?php
require "config.php";
loginRequired();

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=budgetbuddy_records.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["Type", "Category", "Description", "Amount (PHP)", "Date"]);

foreach (getRecords() as $row) {
    if ($row[1] == $_SESSION["user"]) {
        fputcsv($output, [$row[2], $row[3], $row[4], $row[5], $row[6]]);
    }
}
fclose($output);
exit;
?>

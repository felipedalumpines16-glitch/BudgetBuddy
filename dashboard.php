<?php
require "config.php";
loginRequired();

$records = getRecords();
$income = 0;
$expenses = 0;
$myRecords = [];

foreach ($records as $row) {
    if ($row[1] == $_SESSION["user"]) {
        $myRecords[] = $row;
        if ($row[2] == "Income") {
            $income += (float)$row[5];
        } else {
            $expenses += (float)$row[5];
        }
    }
}
$balance = $income - $expenses;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - BudgetBuddy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>BudgetBuddy</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="add.php">Add Record</a>
        <a href="records.php">Records</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>
<main>
    <h2>Hello, <?= h($_SESSION["name"]) ?>!</h2>
    <p>Here is your financial summary.</p>
    <div class="summary">
        <div><small>Total Income</small><h2 class="green"><?= peso($income) ?></h2></div>
        <div><small>Total Expenses</small><h2 class="red"><?= peso($expenses) ?></h2></div>
        <div><small>Remaining Balance</small><h2><?= peso($balance) ?></h2></div>
    </div>

    <section class="panel">
        <h3>Recent Transactions</h3>
        <?php if (count($myRecords) == 0): ?>
            <p>No records yet. <a href="add.php">Add your first transaction.</a></p>
        <?php else: ?>
            <table>
                <tr><th>Date</th><th>Type</th><th>Description</th><th>Amount</th></tr>
                <?php
                $myRecords = array_reverse($myRecords);
                foreach (array_slice($myRecords, 0, 5) as $row):
                ?>
                <tr>
                    <td><?= h($row[6]) ?></td>
                    <td><?= h($row[2]) ?></td>
                    <td><?= h($row[4]) ?></td>
                    <td><?= peso($row[5]) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </section>
</main>
</body>
</html>

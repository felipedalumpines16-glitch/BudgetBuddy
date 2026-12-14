<?php
require "config.php";
loginRequired();

$records = getRecords();
$myRecords = [];
$search = trim($_GET["search"] ?? "");

foreach ($records as $row) {
    if ($row[1] == $_SESSION["user"] &&
        ($search == "" || stripos($row[4], $search) !== false ||
         stripos($row[3], $search) !== false)) {
        $myRecords[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Records - BudgetBuddy</title>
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
    <div class="heading-row">
        <div><h2>Financial Records</h2><p>View, edit, or delete your transactions.</p></div>
        <a class="button-link" href="export.php">Export CSV</a>
    </div>

    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search description or category" value="<?= h($search) ?>">
        <button type="submit">Search</button>
        <a href="records.php">Clear</a>
    </form>

    <section class="panel">
    <?php if (count($myRecords) == 0): ?>
        <p>No transactions found.</p>
    <?php else: ?>
        <table>
            <tr><th>Date</th><th>Type</th><th>Category</th><th>Description</th><th>Amount</th><th>Action</th></tr>
            <?php foreach ($myRecords as $row): ?>
            <tr>
                <td><?= h($row[6]) ?></td>
                <td><?= h($row[2]) ?></td>
                <td><?= h($row[3]) ?></td>
                <td><?= h($row[4]) ?></td>
                <td><?= peso($row[5]) ?></td>
                <td class="actions">
                    <a href="edit.php?id=<?= urlencode($row[0]) ?>">Edit</a>
                    <form method="POST" action="delete.php" onsubmit="return confirm('Delete this record?');">
                        <input type="hidden" name="id" value="<?= h($row[0]) ?>">
                        <button class="delete-button" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    </section>
</main>
</body>
</html>

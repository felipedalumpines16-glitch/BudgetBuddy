<?php
require "config.php";
loginRequired();

$id = $_GET["id"] ?? $_POST["id"] ?? "";
$records = getRecords();
$found = -1;

foreach ($records as $i => $row) {
    if ($row[0] == $id && $row[1] == $_SESSION["user"]) {
        $found = $i;
        break;
    }
}

if ($found == -1) {
    header("Location: records.php");
    exit;
}

$row = $records[$found];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST["type"] ?? "";
    $category = trim($_POST["category"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $amount = $_POST["amount"] ?? "";
    $date = $_POST["date"] ?? "";

    if (!in_array($type, ["Income", "Expense"]) || $category == "" ||
        $description == "" || !is_numeric($amount) || $amount <= 0 ||
        !preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) {
        $message = "Please enter valid information.";
    } else {
        $records[$found][2] = $type;
        $records[$found][3] = $category;
        $records[$found][4] = $description;
        $records[$found][5] = number_format((float)$amount, 2, ".", "");
        $records[$found][6] = $date;
        saveRecords($records);
        header("Location: records.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Record - BudgetBuddy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>BudgetBuddy</h1>
    <nav><a href="dashboard.php">Dashboard</a><a href="add.php">Add Record</a><a href="records.php">Records</a><a href="logout.php">Logout</a></nav>
</header>
<main>
    <section class="form-box">
        <h2>Edit Transaction</h2>
        <p class="message"><?= h($message) ?></p>
        <form method="POST">
            <input type="hidden" name="id" value="<?= h($row[0]) ?>">
            <label>Type</label>
            <select name="type">
                <option value="Income" <?= $row[2] == "Income" ? "selected" : "" ?>>Income</option>
                <option value="Expense" <?= $row[2] == "Expense" ? "selected" : "" ?>>Expense</option>
            </select>
            <label>Category / Source</label>
            <input type="text" name="category" value="<?= h($row[3]) ?>" required>
            <label>Description</label>
            <input type="text" name="description" value="<?= h($row[4]) ?>" required>
            <label>Amount (₱)</label>
            <input type="number" name="amount" min="0.01" step="0.01" value="<?= h($row[5]) ?>" required>
            <label>Date</label>
            <input type="date" name="date" value="<?= h($row[6]) ?>" required>
            <button type="submit">Update Record</button>
            <a href="records.php">Cancel</a>
        </form>
    </section>
</main>
</body>
</html>

<?php
require "config.php";
loginRequired();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST["type"] ?? "";
    $category = $_POST["category"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $amount = $_POST["amount"] ?? "";
    $date = $_POST["date"] ?? "";

    $validCategories = [
        "Food", "Transportation", "Education", "Bills", "Entertainment",
        "Other", "Allowance", "Salary", "Gift", "Other Income"
    ];

    if (!in_array($type, ["Income", "Expense"]) ||
        !in_array($category, $validCategories) ||
        $description == "" || !is_numeric($amount) || $amount <= 0 ||
        !preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) {
        $message = "Please enter valid information.";
    } else {
        $records = getRecords();
        $records[] = [
            uniqid("T"), $_SESSION["user"], $type, $category,
            $description, number_format((float)$amount, 2, ".", ""), $date
        ];
        saveRecords($records);
        header("Location: records.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Record - BudgetBuddy</title>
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
    <section class="form-box">
        <h2>Add Income or Expense</h2>
        <p class="message"><?= h($message) ?></p>
        <form method="POST">
            <label>Type</label>
            <select name="type" id="type" required onchange="changeCategories()">
                <option value="Expense">Expense</option>
                <option value="Income">Income</option>
            </select>

            <label>Category / Source</label>
            <select name="category" id="category" required></select>

            <label>Description</label>
            <input type="text" name="description" required>

            <label>Amount (₱)</label>
            <input type="number" name="amount" min="0.01" step="0.01" required>

            <label>Date</label>
            <input type="date" name="date" value="<?= date("Y-m-d") ?>" required>

            <button type="submit">Save Record</button>
        </form>
    </section>
</main>
<script>
function changeCategories() {
    var type = document.getElementById("type").value;
    var category = document.getElementById("category");
    var list;

    if (type == "Income") {
        list = ["Allowance", "Salary", "Gift", "Other Income"];
    } else {
        list = ["Food", "Transportation", "Education", "Bills", "Entertainment", "Other"];
    }

    category.innerHTML = "";
    for (var i = 0; i < list.length; i++) {
        var option = document.createElement("option");
        option.value = list[i];
        option.text = list[i];
        category.add(option);
    }
}
changeCategories();
</script>
</body>
</html>

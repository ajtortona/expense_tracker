<?php

include "config.php";

$id  = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tracker_tbl WHERE id=$id");
$track = mysqli_fetch_assoc($query);

if (!$track) {
    header("Location: tracker.php");
    exit;
}
$isIncome = $track['balance'] > 0;
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIT ENTRY</title>
    <link rel="stylesheet" href="edit.css">
</head>

<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1> EDIT ENTRY </h1>
            <form method="POST" action="action.php">
                <input type="hidden" name="id" value="<?= $track['id'] ?>">

                <input type="text" name="category" value="<?= htmlspecialchars($track['category']) ?>" required>

                <select name="type">
                    <option value="expense" <?= $isIncome ? '' : 'selected' ?>>Expense (−)</option>
                    <option value="income" <?= $isIncome ? 'selected' : '' ?>>Income (+)</option>
                </select>

                <input type="number" name="balance" step="0.01" min="0" value="<?= abs($track['balance']) ?>" required>
                <input type="date" name="date" value="<?= $track['date'] ?>" required>

                <div class="btn-box">
                    <button type="submit" class="btn" name="update">Update</button>
                    <a href="tracker.php">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
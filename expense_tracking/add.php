<?php 

include "config.php"; 

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEW ENTRY</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1> NEW ENTRY </h1>
            <form method="POST" action="action.php">
                <input type="text" name="category" placeholder="e.g. Allowance, Grocery, Bills." required>
                
                <select name="type">
                    <option value="expense">Expense (−)</option>
                    <option value="income">Income (+)</option>
                </select>

                <input type="number" name="balance" step="0.01" placeholder="e.g. -500 or 200" required>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>

                <div class="btn-box">
                    <button type="submit" class="btn" name="add">Save</button>
                    <a href="tracker.php">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</body>

</html>
<?php

include "config.php";

// Only these columns can be sorted (never put $_GET straight into SQL)
$allowed = ['balance', 'date'];

$sort  = (isset($_GET['sort']) && in_array($_GET['sort'], $allowed)) ? $_GET['sort'] : 'date';
$order = (isset($_GET['order']) && $_GET['order'] === 'asc') ? 'asc' : 'desc';

// Replaces: SELECT * FROM tracker_tbl
$query = mysqli_query($conn, "SELECT * FROM tracker_tbl ORDER BY $sort $order");

// adds up every balance
$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(balance), 0) FROM tracker_tbl"))[0];

// Builds a sortable header link with an arrow
function sortLink($col, $label)
{
    global $sort, $order;
    $nextOrder = ($sort === $col && $order === 'asc') ? 'desc' : 'asc';
    $arrow = ($sort === $col) ? ($order === 'asc' ? '▲' : '▼') : '▲▼';
    return "<a href='?sort=$col&order=$nextOrder' class='sort'>$label <span class='arr'>$arrow</span></a>";
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXPENSE TRACKER</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <div class="container">

        <!-- Header : Tittle and Arrows -->

        <div class="header">
            <a href="home.php" class="arrow" aria-label="Back to Home Page">&larr;</a> <!-- home page -->
            <div>
                <h1>EXPENSE TRACKER</h1>
            </div>
            <a href="unknown.php" class="arrow" aria-label="Next Page">&rarr;</a> <!-- unknown page -->
        </div>

        <div class="band"></div>

        <!-- Balance box -->
        <div class="bal">
            <div id="balance"><?= number_format($total, 2) ?></div>
            <p>Current Balance</p>
        </div>


        <table>
            <!-- Table Heathers -->
            <tr>
                <th>NO</th>
                <th>CATEGORY</th>
                <th><?= sortLink('balance', 'BALANCE') ?></th>
                <th><?= sortLink('date', 'DATE') ?></th>
                <th>ACTIONS</th>
            </tr>

            <?php
            $NO = 1;
            while ($track = mysqli_fetch_assoc($query)) : ?>

                <tr>
                    <td><?= $NO++ ?></td>
                    <td><?= htmlspecialchars($track['category']) ?></td>

                    <?php $neg = $track['balance'] < 0; ?>
                    <td class="<?= $neg ? 'neg' : 'pos' ?>">
                        <?= $neg ? '−' : '+' ?> <?= number_format(abs($track['balance']), 2) ?>
                    </td>

                    <td><?= $track['date'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $track['id'] ?>">Edit</a>
                        <a href="action.php?id=<?= $track['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this entry?')">─</a>
                    </td>
                </tr>

            <?php endwhile; ?>
        </table>

        <!-- Add Entry and Delete All Entry -->
        <div class="actions">
            <a href="add.php">+</a>
            <a href="action.php?delete_all=1" class="btn-deleteall" onclick="return confirm('Delete ALL entries? This cannot be undone.')">🗑</a>
        </div>
    </div>

</body>

</html>
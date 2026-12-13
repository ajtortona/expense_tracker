<?php

include "config.php";

// NEW ENTRY (ADD)
if (isset($_POST['add'])) {
    $category = $_POST['category'];
    $amount   = abs((float)$_POST['balance']);
    $balance  = ($_POST['type'] === 'expense') ? -$amount : $amount;
    $date     = $_POST['date'];

    mysqli_query($conn, "INSERT INTO tracker_tbl (category, balance, date)
                         VALUES ('$category', '$balance', '$date')");

    header("Location: tracker.php");
    exit;
}

// EDIT ENTRY (UPDATE)
if (isset($_POST['update'])) {
    $id       = (int)$_POST['id'];
    $category = $_POST['category'];
    $amount   = abs((float)$_POST['balance']);
    $balance  = ($_POST['type'] === 'expense') ? -$amount : $amount;
    $date     = $_POST['date'];

    mysqli_query($conn, "UPDATE tracker_tbl
                         SET category='$category', balance='$balance', date='$date'
                         WHERE id=$id");

    header("Location: tracker.php");
    exit;
}

// DELETE ENTRY
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    mysqli_query($conn, "DELETE FROM tracker_tbl WHERE id=$id");
    header("Location: tracker.php");
    exit;
}

// DELETE ALL ENTRIES
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM tracker_tbl");

    header("Location: tracker.php");
    exit;
}

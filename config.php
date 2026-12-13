<?php

date_default_timezone_set('Asia/Manila');

$conn = mysqli_connect("localhost", "root", "", "tracker_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>
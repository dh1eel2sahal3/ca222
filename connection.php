<?php
$conn = mysqli_connect("localhost", "root", "", "CA222");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

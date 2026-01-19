<?php
include "connection.php";

$id = $_GET['id'];

$sql = "DELETE FROM just_students WHERE student_id='$id'";
mysqli_query($conn, $sql);

header("Location: select.php");
?>

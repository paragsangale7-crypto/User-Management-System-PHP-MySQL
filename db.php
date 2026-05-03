<?php
$conn = mysqli_connect("localhost", "root", "", "task3_db");

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>
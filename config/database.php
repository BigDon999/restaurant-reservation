<?php
$conn = new mysqli("localhost", "root", "", "reservations");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

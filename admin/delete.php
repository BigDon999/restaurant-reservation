<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM reservations WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit();
?>

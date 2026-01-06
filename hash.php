<?php
$password = "destiny2214"; // desired password
$hashed = password_hash($password, PASSWORD_DEFAULT);
echo $hashed;
?>

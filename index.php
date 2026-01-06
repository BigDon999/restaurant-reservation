<?php
include "config/database.php";

if(isset($_POST['reserve'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $guests = $_POST['guests'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $stmt = $conn->prepare("INSERT INTO reservations (name,email,phone,guests,date,time) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("sssiss",$name,$email,$phone,$guests,$date,$time);

    if($stmt->execute()){
        $success = "Reservation made successfully!";
    } else {
        $error = "Error making reservation.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Reservation</title>
    <style>
        body { font-family: Arial; max-width: 500px; margin: 50px auto; }
        input, select { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
        button { padding: 10px 20px; background:#fca311; color:white; border:none; border-radius:5px; cursor:pointer; }
        button:hover { background:#e59500; }
        p.success { color: green; }
        p.error { color: red; }
    </style>
</head>
<body>

<h2>Reserve a Table</h2>

<?php 
if(isset($success)) echo "<p class='success'>$success</p>";
if(isset($error)) echo "<p class='error'>$error</p>";
?>

<form method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="number" name="guests" placeholder="Number of Guests" required>
    <input type="date" name="date" required>
    <input type="time" name="time" required>
    <button name="reserve">Reserve</button>
</form>

</body>
</html>

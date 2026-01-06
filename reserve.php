<?php
include "config/database.php";
include "config/mail.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1️⃣ Get form data
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $guests = $_POST['guests'];
    $date   = $_POST['date'];
    $time   = $_POST['time'];

    // 2️⃣ Save to database
    $stmt = $conn->prepare(
        "INSERT INTO reservations (name, email, phone, guests, date, time)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssiss", $name, $email, $phone, $guests, $date, $time);
    $stmt->execute();

    // 3️⃣ Send email to customer
    $subject = "Reservation Received";
    $message = "
        <h2>Hello $name</h2>
        <p>Your reservation has been received.</p>
        <p><strong>Status:</strong> Pending</p>
        <p>We will contact you soon.</p>
    ";
    sendMail($email, $subject, $message);

    // 4️⃣ Send email to admin
    $adminEmail = "admin@restaurant.com";
    sendMail(
        $adminEmail,
        "New Reservation Received",
        "
        <h3>New Reservation Alert</h3>
        <p>A new reservation has been made.</p>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Date:</strong> $date</p>
        <p><strong>Time:</strong> $time</p>
        "
    );

    // 5️⃣ Success message
    echo "Reservation submitted successfully!";
}
?>

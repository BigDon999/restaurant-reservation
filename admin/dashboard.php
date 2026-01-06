<?php
session_start();
include "../config/database.php";

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Handle status update
if(isset($_POST['update_status'])){
    $id = $_POST['reservation_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE reservations SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        select, button { padding: 5px; border-radius: 5px; }
        a { color: red; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['admin']; ?></h2>
<a href="logout.php">Logout</a>

<h3>Reservations</h3>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Guests</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM reservations ORDER BY id DESC");
    while($row = $result->fetch_assoc()){
        // Safely get status
        $status = isset($row['status']) ? $row['status'] : 'Pending';

        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['guests']}</td>
            <td>{$row['date']}</td>
            <td>{$row['time']}</td>
            <td>
                <form method='POST' style='margin:0;'>
                    <input type='hidden' name='reservation_id' value='{$row['id']}'>
                    <select name='status' onchange='this.form.submit()'>
                        <option ".($status=='Pending'?'selected':'').">Pending</option>
                        <option ".($status=='Confirmed'?'selected':'').">Confirmed</option>
                        <option ".($status=='Cancelled'?'selected':'').">Cancelled</option>
                    </select>
                    <input type='hidden' name='update_status' value='1'>
                </form>
            </td>
            <td><a href='delete.php?id={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a></td>
        </tr>";
    }
    ?>
</table>

</body>
</html>

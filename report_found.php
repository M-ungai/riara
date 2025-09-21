<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = "";
$msg_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = trim($_POST['item_name']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $date_found = $_POST['date_found'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO found_items (user_id, item_name, description, location, date_found) 
            VALUES ('$user_id', '$item_name', '$description', '$location', '$date_found')";

    if ($conn->query($sql) === TRUE) {
        $message = "Found item reported successfully.";
        $msg_class = "success";
    } else {
        $message = "Error: " . $conn->error;
        $msg_class = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Report Found Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
    <img src="logo.png" alt="Riara Lost & Found Logo" class="logo">
</header>
<div class="container">
    <h2>Report Found Item</h2>

    <?php if ($message): ?>
        <div class="msg <?php echo $msg_class; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Item Name:</label>
        <input type="text" name="item_name" required>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Location Found:</label>
        <input type="text" name="location" required>

        <label>Date Found:</label>
        <input type="date" name="date_found" required>

        <button type="submit">Submit</button>
    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>
</body>
</html>

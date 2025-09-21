<?php
session_start();
include 'db.php';

$message = "";
$msg_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // Check if email already exists
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $message = "Email already registered. Please login.";
        $msg_class = "error";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $password, $role);

        if ($stmt->execute()) {
            // Redirect to login page with success flag
            header("Location: login.php?registered=1");
            exit;
        } else {
            $message = "Error: " . $conn->error;
            $msg_class = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Riara University Lost & Found</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
    <img src="logo.png" alt="Riara Lost & Found Logo" class="logo">
</header>

<div class="container">
    <h2>Register - Riara University Lost & Found</h2>

    <?php if ($message): ?>
        <div class="msg <?php echo $msg_class; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post" action="register.php" autocomplete="off">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone</label>
        <input type="text" name="phone" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Role</label>
        <select name="role" required>
            <option value="student">Student</option>
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit">Register</button>
    </form>

    <!-- Back to Login Button -->
    <form action="login.php" method="get">
        <button type="submit" style="background:#6c757d; margin-top:10px;">Back to Login</button>
    </form>
</div>
</body>
</html>

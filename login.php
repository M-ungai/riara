<?php
session_start();
include 'db.php';

$message = "";
$msg_class = "";

// Check if redirected after registration
if (isset($_GET['registered']) && $_GET['registered'] == 1) {
    $message = "Registration successful. Please login.";
    $msg_class = "success";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Use prepared statement for security
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        // Ensure 'user_id' column exists
        if (isset($row['user_id'])) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['role']    = $row['role'];
                $_SESSION['name']    = $row['name'];

                // Redirect to dashboard after login
                header("Location: dashboard.php");
                exit;
            } else {
                $message = "Invalid password.";
                $msg_class = "error";
            }
        } else {
            $message = "User ID not found in database.";
            $msg_class = "error";
        }
    } else {
        $message = "User not found.";
        $msg_class = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riara University Lost & Found</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
    <img src="logo.png" alt="Riara Lost & Found Logo" class="logo">
</header>
<div class="container">
    <h2>Login</h2>

    <?php if ($message): ?>
        <div class="msg <?php echo $msg_class; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <!-- Back to Register Button -->
    <form action="register.php" method="get">
        <button type="submit" style="background:#6c757d; margin-top:10px;">Register</button>
    </form>
</div>
</body>
</html>

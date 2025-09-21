<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
    <img src="logo.png" alt="Riara Lost & Found Logo" class="logo">
</header>
  <div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
    <p>Role: <?php echo ucfirst($_SESSION['role']); ?></p>

    <div class="dashboard">
      <a href="report_lost.php">Report Lost Item</a>
      <a href="report_found.php">Report Found Item</a>
      <a href="search.php">Search Items</a>
      <a href="logout.php">Logout</a>
    </div>
  </div>
</body>
</html>

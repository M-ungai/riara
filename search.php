<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$results = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = trim($_POST['item_name']);

    // Search lost_items
    $stmt_lost = $conn->prepare("SELECT item_name, description, location, date_lost AS date, 'Lost' AS type FROM lost_items WHERE item_name LIKE ?");
    $like_item = "%$item_name%";
    $stmt_lost->bind_param("s", $like_item);
    $stmt_lost->execute();
    $results_lost = $stmt_lost->get_result();

    // Search found_items
    $stmt_found = $conn->prepare("SELECT item_name, description, location, date_found AS date, 'Found' AS type FROM found_items WHERE item_name LIKE ?");
    $stmt_found->bind_param("s", $like_item);
    $stmt_found->execute();
    $results_found = $stmt_found->get_result();

    // Merge results
    $results = [];
    if ($results_lost->num_rows > 0) {
        while ($row = $results_lost->fetch_assoc()) {
            $results[] = $row;
        }
    }
    if ($results_found->num_rows > 0) {
        while ($row = $results_found->fetch_assoc()) {
            $results[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Items</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
    <img src="logo.png" alt="Riara Lost & Found Logo" class="logo">
</header>
<div class="container">
    <h2>Search for Items</h2>

    <form method="post">
        <label>Item Name:</label>
        <input type="text" name="item_name" required>
        <button type="submit">Search</button>
    </form>

    <?php if (!empty($results)): ?>
        <h3>Search Results:</h3>
        <ul>
            <?php foreach ($results as $row): ?>
                <li>
                    <?php echo htmlspecialchars($row['item_name']); ?> - 
                    <?php echo htmlspecialchars($row['description']); ?> 
                    (<?php echo $row['type']; ?> at: <?php echo htmlspecialchars($row['location']); ?> 
                    on <?php echo htmlspecialchars($row['date']); ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <p>No items found.</p>
    <?php endif; ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>
</body>
</html>

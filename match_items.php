<?php
include 'config.php';

$sql = "SELECT l.lost_id, f.found_id
        FROM lost_items l
        JOIN found_items f
        ON l.item_name = f.item_name
        AND l.location = f.location
        AND l.status = 'Pending'";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    $lost_id = $row['lost_id'];
    $found_id = $row['found_id'];

    $conn->query("INSERT INTO matches (lost_id, found_id) VALUES ('$lost_id', '$found_id')");
}
echo "Matching process completed.";
?>

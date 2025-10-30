<?php
include 'includes/db.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set the first user as admin
$result = $conn->query("UPDATE users SET role='admin' WHERE id = (SELECT MIN(id) FROM (SELECT id FROM users) AS temp)");
if ($result) {
    echo "First user set as admin successfully.";
} else {
    echo "Error: " . $conn->error;
}
?>

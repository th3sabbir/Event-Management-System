<?php
session_start();
include 'includes/functions.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user = get_user($_SESSION['user_id']);
$events = get_events(); // or user's events
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Event Management</a>
            <div class="d-flex ms-auto">
                <span class="navbar-text text-light me-3"><i class="fas fa-user me-1"></i>Welcome, <?php echo htmlspecialchars($_SESSION['user_username']); ?></span>
                <a class="btn btn-outline-light me-2" href="create_event.php">Create Event</a>
                <a class="btn btn-outline-light" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1>Dashboard</h1>
        <div class="row">
            <div class="col-md-8">
                <h3>Your Events</h3>
                <div class="list-group">
                    <?php foreach ($events as $event): ?>
                        <a href="event_details.php?id=<?php echo $event['id']; ?>" class="list-group-item list-group-item-action">
                            <h5><?php echo htmlspecialchars($event['title']); ?></h5>
                            <p><?php echo date('Y-m-d H:i', strtotime($event['date'])); ?> - <?php echo htmlspecialchars($event['location']); ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-4">
                <h3>Quick Actions</h3>
                <a href="create_event.php" class="btn btn-primary btn-lg mb-3">Create New Event</a>
                <?php if ($user['role'] == 'admin'): ?>
                    <a href="admin/index.php" class="btn btn-secondary btn-lg">Admin Panel</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>

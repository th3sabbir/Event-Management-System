<?php
session_start();
include 'includes/functions.php';

$id = $_GET['id'] ?? 0;
$event = get_event($id);
if (!$event) {
    header('Location: index.php');
    exit;
}

$registered = is_logged_in() ? is_registered($_SESSION['user_id'], $id) : false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_logged_in()) {
    $user_id = $_SESSION['user_id'];
    $event_id = $id;

    if (!$registered) {
        $stmt = $conn->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $event_id);
        $stmt->execute();
        $registered = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - Event Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Event Management</a>
            <div class="d-flex ms-auto">
                <?php if (is_logged_in()): ?>
                    <a class="btn btn-outline-light me-2" href="dashboard.php">Dashboard</a>
                    <a class="btn btn-outline-light" href="logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-outline-light me-2" href="login.php">Login</a>
                    <a class="btn btn-outline-light" href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h1><?php echo htmlspecialchars($event['title']); ?></h1>
                <p class="text-muted"><?php echo date('F j, Y \a\t g:i A', strtotime($event['date'])); ?> | <?php echo htmlspecialchars($event['location']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                <?php if (is_logged_in()): ?>
                    <?php if ($registered): ?>
                        <button class="btn btn-success" disabled>You are registered</button>
                    <?php else: ?>
                        <form method="POST" style="display: inline;">
                            <button type="submit" class="btn btn-primary">Register for Event</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Login to Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>

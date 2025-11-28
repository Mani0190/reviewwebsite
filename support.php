<?php
require 'config.php';
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$message = '';

if (isset($_POST['send_message'])) {
    $msg = sanitize($_POST['message']);
    $stmt = $pdo->prepare("INSERT INTO support_messages (user_id, message) VALUES (?, ?)");
    $stmt->execute([$user_id, $msg]);
    $message = "Message sent to support!";
}

$stmt = $pdo->prepare("SELECT * FROM support_messages WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$messages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h3><?php echo ucfirst($role); ?> Panel</h3>
            <a href="<?php echo $role; ?>/dashboard.php">Home</a>
            <a href="logout.php">Logout</a>
        </div>
        <div class="main-content">
            <h2>Customer Support</h2>
            <?php if($message): ?>
                <div class="badge badge-success" style="display:block; margin-bottom:15px;"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="card">
                <form method="POST">
                    <div class="form-group">
                        <label>Your Message</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <div class="card">
                <h3>Message History</h3>
                <?php foreach($messages as $msg): ?>
                <div style="border-bottom: 1px solid #333; padding: 10px 0;">
                    <p><strong>You:</strong> <?php echo $msg['message']; ?></p>
                    <?php if($msg['reply']): ?>
                        <p style="color: var(--success); margin-left: 20px;"><strong>Admin:</strong> <?php echo $msg['reply']; ?></p>
                    <?php else: ?>
                        <p style="color: var(--text-muted); margin-left: 20px;"><em>Waiting for reply...</em></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>

<?php
require 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = sanitize($_POST['role']);
    $mobile = sanitize($_POST['mobile']);
    $referral_code = sanitize($_POST['referral']);

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if username or mobile exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR mobile = ?");
        $stmt->execute([$username, $mobile]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Username or Mobile already exists!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            try {
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("INSERT INTO users (username, password, role, mobile) VALUES (?, ?, ?, ?)");
                $stmt->execute([$username, $hashed_password, $role, $mobile]);
                $new_user_id = $pdo->lastInsertId();

                // Handle Referral
                if (!empty($referral_code)) {
                    // Assuming referral code is the username of the referrer
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                    $stmt->execute([$referral_code]);
                    $referrer = $stmt->fetch();

                    if ($referrer) {
                        $stmt = $pdo->prepare("INSERT INTO referrals (referrer_id, referee_id) VALUES (?, ?)");
                        $stmt->execute([$referrer['id'], $new_user_id]);
                    }
                }

                $pdo->commit();
                $success = "Registration successful! <a href='login.php'>Login here</a>";
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Review App</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-box">
            <h2>Create Account</h2>
            <?php if($error): ?>
                <div class="badge badge-danger" style="display:block; margin-bottom:15px;"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="badge badge-success" style="display:block; margin-bottom:15px;"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Account Type</label>
                    <select name="role" class="form-control" required>
                        <option value="worker">Worker</option>
                        <option value="customer">Customer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" name="mobile" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Referral Code (Optional)</label>
                    <input type="text" name="referral" class="form-control">
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" required> I agree to the <a href="#">Privacy Policy</a>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
            <p style="margin-top: 15px;">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>

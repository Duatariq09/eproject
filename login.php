<?php
require_once 'includes/db.php';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];

        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($user['role'] == 'doctor') {
            // Check if doctor is approved
            $stmt_doc = $pdo->prepare("SELECT is_approved FROM doctors WHERE user_id = ?");
            $stmt_doc->execute([$user['id']]);
            $doc = $stmt_doc->fetch();
            if ($doc && $doc['is_approved'] == 1) {
                header("Location: doctor/dashboard.php");
            } else {
                // Not approved, destroy session
                session_destroy();
                $error = "Your account is pending admin approval.";
            }
        } else {
            header("Location: patient/dashboard.php");
        }
        if (empty($error)) exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<div class="form-container">
    <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 20px;">Login to Your Account</h2>
    <?php if($error): ?>
        <div style="color: red; margin-bottom: 15px; text-align: center;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="" autocomplete="off">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="off">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn-primary" style="width: 100%;">Login</button>
        <p style="text-align: center; margin-top: 15px;">
            Don't have an account? <a href="register.php" style="color: var(--primary-color);">Register here</a>.
        </p>
    </form>
</div>

<?php include 'includes/footer.php'; ?>

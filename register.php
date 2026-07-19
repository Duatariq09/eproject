<?php
require_once 'includes/db.php';
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    // Generate random MRN
    $mrn = 'MRN-' . rand(10000, 99999);

    // Check if username exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        $error = "Username already exists. Please choose another.";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'patient')");
            $stmt->execute([$username, $hashed_password]);
            $user_id = $pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO patients (user_id, name, mobile, email, address, medical_record_number) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $name, $mobile, $email, $address, $mrn]);

            $pdo->commit();
            $success = "Registration successful! Your Medical Record Number is: " . htmlspecialchars($mrn) . ". You can now login.";
        } catch(PDOException $e) {
            $pdo->rollBack();
            $error = "Registration failed. Error: " . $e->getMessage();
        }
    }
}
?>

<div class="form-container" style="max-width: 600px;">
    <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 20px;">Patient Registration</h2>
    <?php if($error): ?>
        <div style="color: red; margin-bottom: 15px; text-align: center;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div style="color: green; margin-bottom: 15px; text-align: center;"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <form method="POST" action="" autocomplete="off" onsubmit="return validateRegisterForm()">
        <div class="form-group">
            <label>Name *</label>
            <input type="text" id="reg_name" name="name" required autocomplete="off" pattern="^[A-Za-z\s]+$" title="Only alphabets and spaces are allowed">
        </div>
        <div class="form-group">
            <label>Username * (Must be unique)</label>
            <input type="text" id="reg_username" name="username" required autocomplete="off" pattern="^[A-Za-z0-9_]+$" title="Username can only contain letters, numbers, and underscores">
        </div>
        <div class="form-group">
            <label>Password *</label>
            <input type="password" id="reg_password" name="password" required autocomplete="new-password" pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}" title="Must contain at least 8 characters, one alphabet, one number and one special character">
        </div>
        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" id="reg_email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mobile Number *</label>
            <input type="text" id="reg_mobile" name="mobile" required>
        </div>
        <div class="form-group">
            <label>Address *</label>
            <textarea name="address" rows="3" required></textarea>
        </div>
        <button type="submit" class="btn-primary" style="width: 100%;">Register</button>
        <p style="text-align: center; margin-top: 15px;">
            Already have an account? <a href="login.php" style="color: var(--primary-color);">Login here</a>.
        </p>
        <p style="text-align: center; margin-top: 5px;">
            Are you a doctor? <a href="register_doctor.php" style="color: var(--primary-color);">Register here</a>.
        </p>
    </form>
</div>

<script>
function validateRegisterForm() {
    var email = document.getElementById('reg_email').value;
    var mobile = document.getElementById('reg_mobile').value;
    
    // Email validation: must contain at least one alphabet in the first part
    var emailPattern = /^(?=.*[A-Za-z].*@)[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    if (!emailPattern.test(email)) {
        showCustomAlert('Email must contain at least one alphabet in the first part.\\nExample: user123@example.com', 'error');
        return false;
    }
    
    // Mobile validation: only numbers and optional leading +
    var mobilePattern = /^\+?[0-9]+$/;
    if (!mobilePattern.test(mobile)) {
        showCustomAlert('Mobile number can only contain numbers and an optional leading +.\\nExample: +923001234567 or 03001234567', 'error');
        return false;
    }
    
    return true;
}
</script>

<?php include 'includes/footer.php'; ?>

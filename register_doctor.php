<?php
require_once 'includes/db.php';
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $city_id = $_POST['city_id'];
    $specialty_id = $_POST['specialty_id'];
    $fee = $_POST['fee'];
    $bio = trim($_POST['bio']);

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

            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'doctor')");
            $stmt->execute([$username, $hashed_password]);
            $user_id = $pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO doctors (user_id, city_id, specialty_id, name, gender, phone, email, address, fee, bio, is_approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([$user_id, $city_id, $specialty_id, $name, $gender, $phone, $email, $address, $fee, $bio]);

            $pdo->commit();
            $success = "Registration successful! Your account is pending admin approval. You can login once approved.";
        } catch(PDOException $e) {
            $pdo->rollBack();
            $error = "Registration failed. Error: " . $e->getMessage();
        }
    }
}

// Fetch cities and specialties for dropdowns
$cities = $pdo->query("SELECT * FROM cities")->fetchAll();
$specialties = $pdo->query("SELECT * FROM specialties")->fetchAll();
?>

<div class="form-container" style="max-width: 800px;">
    <h2 style="text-align: center; color: var(--primary-color); margin-bottom: 20px;">Doctor Registration</h2>
    <?php if($error): ?>
        <div style="color: red; margin-bottom: 15px; text-align: center;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div style="color: green; margin-bottom: 15px; text-align: center;"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <form method="POST" action="" autocomplete="off" onsubmit="return validateDoctorRegisterForm()">
        <div class="form-group" style="display:flex; gap: 20px;">
            <div style="flex:1;">
                <label>Name *</label>
                <input type="text" id="reg_name" name="name" required autocomplete="off" pattern="^[A-Za-z\s.]+$" title="Only alphabets, spaces and dot are allowed">
            </div>
            <div style="flex:1;">
                <label>Gender *</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
        </div>
        <div class="form-group" style="display:flex; gap: 20px;">
            <div style="flex:1;">
                <label>Username * (Must be unique)</label>
                <input type="text" id="reg_username" name="username" required autocomplete="off" pattern="^[A-Za-z0-9_]+$" title="Username can only contain letters, numbers, and underscores">
            </div>
            <div style="flex:1;">
                <label>Password *</label>
                <input type="password" id="reg_password" name="password" required autocomplete="new-password" pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}" title="Must contain at least 8 characters, one alphabet, one number and one special character">
            </div>
        </div>
        <div class="form-group" style="display:flex; gap: 20px;">
            <div style="flex:1;">
                <label>Email Address *</label>
                <input type="email" id="reg_email" name="email" required>
            </div>
            <div style="flex:1;">
                <label>Phone Number *</label>
                <input type="text" id="reg_phone" name="phone" required>
            </div>
        </div>
        <div class="form-group" style="display:flex; gap: 20px;">
            <div style="flex:1;">
                <label>City *</label>
                <select name="city_id" required>
                    <option value="">Select City</option>
                    <?php foreach($cities as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="flex:1;">
                <label>Specialty *</label>
                <select name="specialty_id" required>
                    <option value="">Select Specialty</option>
                    <?php foreach($specialties as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Consultation Fee (PKR) *</label>
            <input type="number" name="fee" required min="0">
        </div>
        <div class="form-group">
            <label>Clinic/Hospital Address *</label>
            <textarea name="address" rows="2" required></textarea>
        </div>
        <div class="form-group">
            <label>Professional Bio</label>
            <textarea name="bio" rows="3"></textarea>
        </div>
        <button type="submit" class="btn-primary" style="width: 100%;">Register as Doctor</button>
        <p style="text-align: center; margin-top: 15px;">
            Already have an account? <a href="login.php" style="color: var(--primary-color);">Login here</a>.
        </p>
    </form>
</div>

<script>
function validateDoctorRegisterForm() {
    var email = document.getElementById('reg_email').value;
    var phone = document.getElementById('reg_phone').value;
    
    // Email validation
    var emailPattern = /^(?=.*[A-Za-z].*@)[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
    if (!emailPattern.test(email)) {
        showCustomAlert('Email must contain at least one alphabet in the first part.\\nExample: user123@example.com', 'error');
        return false;
    }
    
    // Phone validation
    var phonePattern = /^\+?[0-9]+$/;
    if (!phonePattern.test(phone)) {
        showCustomAlert('Phone number can only contain numbers and an optional leading +.\\nExample: +923001234567 or 03001234567', 'error');
        return false;
    }
    
    return true;
}
</script>

<?php include 'includes/footer.php'; ?>

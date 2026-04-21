<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (isLoggedIn()) redirect('index.php');

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $password = $_POST['password'];
    $role = sanitizeInput($_POST['role']);

    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($role)) {
        $error = "All fields are required.";
    } else {
        // Security: Check if admin exists
        $checkAdmin = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
        
        if ($checkAdmin > 0 && $role === 'seller') {
            $error = "Public seller registration is disabled for security reasons.";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email already exists.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                
                // If no admin exists, make the first user an admin
                if ($checkAdmin == 0) {
                    $role = 'admin';
                }

                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$name, $email, $phone, $hashedPassword, $role])) {
                    $success = ($role === 'admin') ? "Admin account created! You can now login." : "Registration successful! You can now login.";
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
        }
    }
}

// Check if admin exists for UI purposes
$adminExists = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() > 0;

require_once '../includes/header.php';
?>

<div class="container" style="max-width: 500px; margin-top: 4rem;">
    <div class="card" style="padding: 2rem;">
        <h2 style="text-align: center; margin-bottom: 2rem;">
            <?php echo $adminExists ? 'Create Account' : 'Initial Admin Registration'; ?>
        </h2>
        
        <?php if ($error): ?>
            <div class="badge badge-danger" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="badge badge-success" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Full Name</label>
                <input type="text" name="name" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Phone Number</label>
                <input type="text" name="phone" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Account Type</label>
                <select name="role" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                    <option value="buyer">Buyer</option>
                    <?php if (!$adminExists): ?>
                        <option value="admin">Administrator</option>
                    <?php endif; ?>
                </select>
                <?php if ($adminExists): ?>
                    <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 0.5rem;">* To register as a seller, please contact the Admin.</p>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem;">Register</button>
        </form>
        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-light);">
            Already have an account? <a href="login.php" style="color: var(--primary); text-decoration: none;">Login here</a>
        </p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (isLoggedIn()) redirect('index.php');

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Both fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect based on role
            switch ($user['role']) {
                case 'admin': redirect('admin/dashboard.php'); break;
                case 'sales_manager': redirect('staff/sales_manager/dashboard.php'); break;
                case 'inventory_manager': redirect('staff/inventory_manager/dashboard.php'); break;
                case 'support': redirect('staff/support/dashboard.php'); break;
                case 'seller': redirect('client/sellers/dashboard.php'); break;
                case 'buyer': redirect('client/buyers/dashboard.php'); break;
                default: redirect('index.php'); break;
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container" style="max-width: 400px; margin-top: 6rem;">
    <div class="card" style="padding: 2rem;">
        <h2 style="text-align: center; margin-bottom: 2rem;">Welcome Back</h2>
        
        <?php if ($error): ?>
            <div class="badge badge-danger" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                <input type="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
                <input type="password" name="password" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem;">Login</button>
        </form>
        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: var(--text-light);">
            Don't have an account? <a href="register.php" style="color: var(--primary); text-decoration: none;">Register here</a>
        </p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

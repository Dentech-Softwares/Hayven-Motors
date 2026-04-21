<?php
require_once '../includes/auth.php';
requireRole('admin');

$error = "";
$success = "";

if (!isset($_GET['id'])) {
    redirect('admin/manage_staff.php');
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role != 'admin'");
$stmt->execute([$id]);
$staff = $stmt->fetch();

if (!$staff) {
    redirect('admin/manage_staff.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $role = sanitizeInput($_POST['role']);
    $password = $_POST['password']; // Optional password update

    if (empty($name) || empty($email) || empty($phone) || empty($role)) {
        $error = "Name, Email, Phone, and Role are required.";
    } else {
        // Check if email is taken by another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $error = "Email already exists.";
        } else {
            if (!empty($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, password = ?, role = ? WHERE id = ?");
                $result = $stmt->execute([$name, $email, $phone, $hashedPassword, $role, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, role = ? WHERE id = ?");
                $result = $stmt->execute([$name, $email, $phone, $role, $id]);
            }

            if ($result) {
                $success = "Staff member updated successfully!";
                // Refresh staff data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$id]);
                $staff = $stmt->fetch();
            } else {
                $error = "Failed to update staff member.";
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container" style="max-width: 600px; margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Edit Staff Member</h2>
        <a href="manage_staff.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="card" style="padding: 2rem;">
        <?php if ($error): ?>
            <div class="badge badge-danger" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="badge badge-success" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Full Name</label>
                <input type="text" name="name" value="<?php echo $staff['name']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                <input type="email" name="email" value="<?php echo $staff['email']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Phone Number</label>
                <input type="text" name="phone" value="<?php echo $staff['phone']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">New Password (Leave blank to keep current)</label>
                <input type="password" name="password" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Role</label>
                <select name="role" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                    <option value="sales_manager" <?php if ($staff['role'] == 'sales_manager') echo 'selected'; ?>>Sales Manager</option>
                    <option value="inventory_manager" <?php if ($staff['role'] == 'inventory_manager') echo 'selected'; ?>>Inventory Manager</option>
                    <option value="support" <?php if ($staff['role'] == 'support') echo 'selected'; ?>>Customer Support</option>
                    <option value="seller" <?php if ($staff['role'] == 'seller') echo 'selected'; ?>>Seller</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem;">Update Account</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

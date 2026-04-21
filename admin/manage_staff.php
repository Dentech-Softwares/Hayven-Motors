<?php
require_once '../includes/auth.php';
requireRole('admin');

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$id]);
    header("Location: manage_staff.php?success=deleted");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE role IN ('sales_manager', 'inventory_manager', 'support') ORDER BY created_at DESC");
$stmt->execute();
$staff_members = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Manage Staff Members</h2>
        <a href="add_staff.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Staff</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="badge badge-success" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;">Operation successful!</div>
    <?php endif; ?>

    <div class="card" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: var(--bg); border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem;">Name</th>
                    <th style="padding: 1rem;">Email</th>
                    <th style="padding: 1rem;">Phone</th>
                    <th style="padding: 1rem;">Role</th>
                    <th style="padding: 1rem;">Joined</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($staff_members as $staff): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 1rem;"><?php echo $staff['name']; ?></td>
                        <td style="padding: 1rem;"><?php echo $staff['email']; ?></td>
                        <td style="padding: 1rem;"><?php echo $staff['phone']; ?></td>
                        <td style="padding: 1rem;">
                            <span class="badge badge-primary"><?php echo str_replace('_', ' ', $staff['role']); ?></span>
                        </td>
                        <td style="padding: 1rem; font-size: 0.85rem; color: var(--text-light);">
                            <?php echo date('M d, Y', strtotime($staff['created_at'])); ?>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 1rem;">
                                <a href="edit_staff.php?id=<?php echo $staff['id']; ?>" style="color: var(--primary); text-decoration: none;"><i class="fas fa-edit"></i> Edit</a>
                                <a href="?delete=<?php echo $staff['id']; ?>" onclick="return confirm('Are you sure?')" style="color: var(--danger); text-decoration: none;"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($staff_members)): ?>
                    <tr>
                        <td colspan="6" style="padding: 2rem; text-align: center; color: var(--text-light);">No staff members found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

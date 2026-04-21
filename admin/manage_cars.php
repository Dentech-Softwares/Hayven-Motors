<?php
require_once '../includes/auth.php';
requireRole(['admin', 'sales_manager']);

// Handle status updates
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $pdo->prepare("UPDATE cars SET status = 'approved', approved_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->execute([$id]);
    
    // If approved from dashboard, redirect back to dashboard
    if (strpos($_SERVER['HTTP_REFERER'], 'dashboard.php') !== false) {
        header("Location: dashboard.php?success=approved");
    } else {
        header("Location: manage_cars.php?success=approved");
    }
    exit();
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_cars.php?success=rejected");
    exit();
}

if (isset($_GET['sold'])) {
    $id = (int)$_GET['sold'];
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE cars SET status = 'sold', sold_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$id]);
        
        // Get car price
        $stmt = $pdo->prepare("SELECT price FROM cars WHERE id = ?");
        $stmt->execute([$id]);
        $car = $stmt->fetch();

        // Record sale
        $stmt = $pdo->prepare("INSERT INTO sold_records (car_id, price) VALUES (?, ?)");
        $stmt->execute([$id, $car['price']]);

        $pdo->commit();
        header("Location: manage_cars.php?success=sold");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: manage_cars.php?error=sale_failed");
        exit();
    }
}

$stmt = $pdo->prepare("SELECT cars.*, users.name as seller_name FROM cars JOIN users ON cars.seller_id = users.id ORDER BY created_at DESC");
$stmt->execute();
$cars = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Manage Car Listings</h2>
        <a href="dashboard.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="badge badge-success" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;">Operation successful!</div>
    <?php endif; ?>

    <div class="card" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: var(--bg); border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem;">Code</th>
                    <th style="padding: 1rem;">Car</th>
                    <th style="padding: 1rem;">Seller</th>
                    <th style="padding: 1rem;">Price</th>
                    <th style="padding: 1rem;">Status</th>
                    <th style="padding: 1rem;">Date</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cars as $car): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 1rem; font-weight: 600;"><?php echo $car['car_code']; ?></td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 500;"><?php echo $car['title']; ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-light);"><?php echo $car['brand'] . " " . $car['model']; ?></div>
                        </td>
                        <td style="padding: 1rem;"><?php echo $car['seller_name']; ?></td>
                        <td style="padding: 1rem;"><?php echo formatPrice($car['price']); ?></td>
                        <td style="padding: 1rem;">
                            <?php if ($car['status'] == 'pending'): ?>
                                <span class="badge badge-warning">Pending</span>
                            <?php elseif ($car['status'] == 'approved'): ?>
                                <span class="badge badge-success">Approved</span>
                            <?php elseif ($car['status'] == 'sold'): ?>
                                <span class="badge badge-danger">Sold</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; font-size: 0.85rem; color: var(--text-light);">
                            <?php echo date('M d, Y', strtotime($car['created_at'])); ?>
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <?php if ($car['status'] == 'pending'): ?>
                                    <a href="?approve=<?php echo $car['id']; ?>" class="btn btn-primary" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">Approve</a>
                                    <a href="?reject=<?php echo $car['id']; ?>" class="btn btn-outline" onclick="return confirm('Reject and delete listing?')" style="padding: 0.4rem 0.75rem; font-size: 0.8rem; color: var(--danger); border-color: var(--danger);">Reject</a>
                                <?php elseif ($car['status'] == 'approved'): ?>
                                    <a href="?sold=<?php echo $car['id']; ?>" class="btn btn-outline" style="padding: 0.4rem 0.75rem; font-size: 0.8rem; border-color: var(--success); color: var(--success);">Mark Sold</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($cars)): ?>
                    <tr>
                        <td colspan="7" style="padding: 2rem; text-align: center; color: var(--text-light);">No cars found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

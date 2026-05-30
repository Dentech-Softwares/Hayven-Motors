<?php
require_once '../../includes/auth.php';
requireRole(['admin', 'inventory_manager']);

// Handle deletion logic
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->execute([$id]);
    redirect('staff/inventory_manager/dashboard.php?success=deleted');
    exit();
}

$stmt = $pdo->prepare("SELECT cars.*, (SELECT image_path FROM car_images WHERE car_id = cars.id LIMIT 1) as main_image FROM cars ORDER BY created_at DESC");
$stmt->execute();
$cars = $stmt->fetchAll();

require_once '../../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Inventory Manager Dashboard</h2>
        <a href="add_car.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Car Listing</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="badge badge-success" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;">Listing deleted successfully!</div>
    <?php endif; ?>

    <div class="card" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: var(--bg); border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem;">Image</th>
                    <th style="padding: 1rem;">Code</th>
                    <th style="padding: 1rem;">Car Details</th>
                    <th style="padding: 1rem;">Price</th>
                    <th style="padding: 1rem;">Status</th>
                    <th style="padding: 1rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cars as $car): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 1rem;">
                            <?php if ($car['main_image']): ?>
                                <img src="../../assets/images/<?php echo $car['main_image']; ?>" style="width: 60px; height: 40px; object-fit: cover; border-radius: 0.25rem;">
                            <?php else: ?>
                                <div style="width: 60px; height: 40px; background-color: var(--bg); border-radius: 0.25rem; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; color: var(--text-light);">No Image</div>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; font-weight: 600;"><?php echo $car['car_code']; ?></td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 500;"><?php echo $car['title']; ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-light);"><?php echo $car['brand'] . " " . $car['model'] . " (" . $car['year'] . ")"; ?></div>
                        </td>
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
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="<?php echo getBaseUrl(); ?>admin/edit_car.php?id=<?php echo $car['id']; ?>" class="btn btn-outline" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;"><i class="fas fa-edit"></i> Edit</a>
                                <a href="dashboard.php?delete=<?php echo $car['id']; ?>" class="btn btn-outline" onclick="return confirm('Delete this listing?')" style="padding: 0.4rem 0.75rem; font-size: 0.8rem; color: var(--danger); border-color: var(--danger);"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($cars)): ?>
                    <tr>
                        <td colspan="6" style="padding: 2rem; text-align: center; color: var(--text-light);">No cars in inventory.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

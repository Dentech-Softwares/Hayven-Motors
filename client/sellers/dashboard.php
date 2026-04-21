<?php
require_once '../../includes/auth.php';
requireRole('seller');

$seller_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT cars.*, (SELECT image_path FROM car_images WHERE car_id = cars.id LIMIT 1) as main_image FROM cars WHERE seller_id = ? ORDER BY created_at DESC");
$stmt->execute([$seller_id]);
$my_cars = $stmt->fetchAll();

require_once '../../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>My Car Listings</h2>
        <a href="../../staff/inventory_manager/add_car.php" class="btn btn-primary"><i class="fas fa-plus"></i> Sell New Car</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
        <?php foreach ($my_cars as $car): ?>
            <div class="card">
                <?php if ($car['main_image']): ?>
                    <img src="../../assets/images/<?php echo $car['main_image']; ?>" style="width: 100%; height: 200px; object-fit: cover;">
                <?php else: ?>
                    <div style="width: 100%; height: 200px; background-color: var(--bg); display: flex; align-items: center; justify-content: center; color: var(--text-light);">No Image Uploaded</div>
                <?php endif; ?>
                
                <div style="padding: 1.25rem;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                        <h3 style="font-size: 1.1rem;"><?php echo $car['title']; ?></h3>
                        <?php if ($car['status'] == 'pending'): ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php elseif ($car['status'] == 'approved'): ?>
                            <span class="badge badge-success">Live</span>
                        <?php elseif ($car['status'] == 'sold'): ?>
                            <span class="badge badge-danger">Sold</span>
                        <?php endif; ?>
                    </div>
                    <div style="color: var(--primary); font-weight: 700; font-size: 1.2rem; margin-bottom: 1rem;">
                        <?php echo formatPrice($car['price']); ?>
                    </div>
                    <div style="display: flex; gap: 0.5rem; font-size: 0.85rem; color: var(--text-light); margin-bottom: 1.5rem;">
                        <span><i class="fas fa-calendar"></i> <?php echo $car['year']; ?></span>
                        <span><i class="fas fa-tachometer-alt"></i> <?php echo number_format($car['mileage']); ?> km</span>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="../../car_details.php?id=<?php echo $car['id']; ?>" class="btn btn-outline" style="flex: 1; justify-content: center; font-size: 0.85rem;">View</a>
                        <a href="../../messaging/messages.php" class="btn btn-outline" style="flex: 1; justify-content: center; font-size: 0.85rem;"><i class="fas fa-envelope"></i> Enquiries</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($my_cars)): ?>
            <div style="grid-column: 1/-1; padding: 4rem; text-align: center; background: white; border-radius: 0.75rem; border: 1px dashed var(--border);">
                <i class="fas fa-car" style="font-size: 3rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p style="color: var(--text-light);">You haven't listed any cars yet.</p>
                <a href="../../staff/inventory_manager/add_car.php" class="btn btn-primary" style="margin-top: 1rem;">Start Selling</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

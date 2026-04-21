<?php
require_once '../includes/auth.php';
requireRole(['admin', 'sales_manager']);

$stmt = $pdo->prepare("SELECT sold_records.*, cars.title, cars.car_code, cars.brand, cars.model, users.name as buyer_name FROM sold_records JOIN cars ON sold_records.car_id = cars.id LEFT JOIN users ON sold_records.buyer_id = users.id ORDER BY sold_date DESC");
$stmt->execute();
$sold_cars = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Sold Cars History</h2>
        <a href="dashboard.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="card" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: var(--bg); border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem;">Code</th>
                    <th style="padding: 1rem;">Car Details</th>
                    <th style="padding: 1rem;">Buyer</th>
                    <th style="padding: 1rem;">Sold Price</th>
                    <th style="padding: 1rem;">Sold Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sold_cars as $sold): ?>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 1rem; font-weight: 600;"><?php echo $sold['car_code']; ?></td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 500;"><?php echo $sold['title']; ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-light);"><?php echo $sold['brand'] . " " . $sold['model']; ?></div>
                        </td>
                        <td style="padding: 1rem;"><?php echo $sold['buyer_name'] ? $sold['buyer_name'] : 'N/A'; ?></td>
                        <td style="padding: 1rem;"><?php echo formatPrice($sold['price']); ?></td>
                        <td style="padding: 1rem; font-size: 0.85rem; color: var(--text-light);">
                            <?php echo date('M d, Y', strtotime($sold['sold_date'])); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($sold_cars)): ?>
                    <tr>
                        <td colspan="5" style="padding: 2rem; text-align: center; color: var(--text-light);">No sold cars found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

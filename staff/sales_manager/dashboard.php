<?php
require_once '../../includes/auth.php';
requireRole(['admin', 'sales_manager']);

// Sales analytics for last 6 months
$stmt = $pdo->prepare("
    SELECT COUNT(*) as count, SUM(price) as total_revenue 
    FROM sold_records 
    WHERE sold_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
");
$stmt->execute();
$analytics = $stmt->fetch();

// Recently sold
$stmt = $pdo->prepare("
    SELECT cars.title, cars.car_code, sold_records.price, sold_records.sold_date 
    FROM sold_records 
    JOIN cars ON sold_records.car_id = cars.id 
    ORDER BY sold_date DESC LIMIT 5
");
$stmt->execute();
$recent_sales = $stmt->fetchAll();

// Pending approvals
$pending_count = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'pending'")->fetchColumn();

require_once '../../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 2rem;">Sales Manager Dashboard</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--success);">
            <div style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Sales (Last 6 Months)</div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $analytics['count']; ?> Cars</div>
        </div>
        <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Total Revenue (6 Mo)</div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo formatPrice($analytics['total_revenue'] ?: 0); ?></div>
        </div>
        <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--accent);">
            <div style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Pending Approvals</div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $pending_count; ?> Listings</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div class="card" style="padding: 1.5rem;">
            <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-chart-line"></i> Recent Sales</h3>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: var(--bg); border-bottom: 1px solid var(--border);">
                            <th style="padding: 1rem;">Code</th>
                            <th style="padding: 1rem;">Car</th>
                            <th style="padding: 1rem;">Price</th>
                            <th style="padding: 1rem;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_sales as $sale): ?>
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 1rem; font-weight: 600;"><?php echo $sale['car_code']; ?></td>
                                <td style="padding: 1rem;"><?php echo $sale['title']; ?></td>
                                <td style="padding: 1rem;"><?php echo formatPrice($sale['price']); ?></td>
                                <td style="padding: 1rem; font-size: 0.85rem; color: var(--text-light);">
                                    <?php echo date('M d, Y', strtotime($sale['sold_date'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_sales)): ?>
                            <tr>
                                <td colspan="4" style="padding: 2rem; text-align: center; color: var(--text-light);">No recent sales.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card" style="padding: 1.5rem;">
            <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-tasks"></i> Quick Actions</h3>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <a href="../../admin/manage_cars.php" class="btn btn-primary" style="justify-content: center;"><i class="fas fa-check-circle"></i> Approve Listings</a>
                <a href="../../admin/sold_cars.php" class="btn btn-outline" style="justify-content: center;"><i class="fas fa-history"></i> Sales History</a>
                <a href="../../messaging/messages.php" class="btn btn-outline" style="justify-content: center;"><i class="fas fa-envelope"></i> All Messages</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

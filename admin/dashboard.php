<?php
require_once '../includes/auth.php';
requireRole('admin');

// Statistics
$total_cars = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$pending_cars = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'pending'")->fetchColumn();
$sold_cars = $pdo->query("SELECT COUNT(*) FROM cars WHERE status = 'sold'")->fetchColumn();
$total_staff = $pdo->query("SELECT COUNT(*) FROM users WHERE role IN ('sales_manager', 'inventory_manager', 'support')")->fetchColumn();

// Pending approvals for table
$stmt = $pdo->prepare("SELECT cars.*, users.name as seller_name FROM cars JOIN users ON cars.seller_id = users.id WHERE status = 'pending' ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$pending_list = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 2rem;">Admin Dashboard</h2>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="badge badge-success" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;">Car listing approved! It is now live on the homepage.</div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Total Cars</div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $total_cars; ?></div>
        </div>
        <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--accent);">
            <div style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Pending Approval</div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $pending_cars; ?></div>
        </div>
        <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--success);">
            <div style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Cars Sold</div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $sold_cars; ?></div>
        </div>
        <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--secondary);">
            <div style="color: var(--text-light); font-size: 0.875rem; font-weight: 500;">Staff Members</div>
            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $total_staff; ?></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        <div class="card" style="padding: 1.5rem;">
            <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-users-cog"></i> Staff Management</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="add_staff.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Staff</a>
                <a href="manage_staff.php" class="btn btn-outline"><i class="fas fa-list"></i> Manage Staff</a>
            </div>
        </div>
        <div class="card" style="padding: 1.5rem;">
            <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-car"></i> Car Management</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="manage_cars.php" class="btn btn-primary"><i class="fas fa-tasks"></i> Approve Listings</a>
                <a href="sold_cars.php" class="btn btn-outline"><i class="fas fa-dollar-sign"></i> Sold History</a>
            </div>
        </div>
    </div>

    <?php if (!empty($pending_list)): ?>
    <div class="card" style="margin-top: 2rem; padding: 1.5rem;">
        <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-clock"></i> Recent Pending Approvals</h3>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background-color: var(--bg); border-bottom: 1px solid var(--border);">
                        <th style="padding: 1rem;">Code</th>
                        <th style="padding: 1rem;">Car</th>
                        <th style="padding: 1rem;">Seller</th>
                        <th style="padding: 1rem;">Price</th>
                        <th style="padding: 1rem;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending_list as $p): ?>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 1rem; font-weight: 600;"><?php echo $p['car_code']; ?></td>
                            <td style="padding: 1rem;"><?php echo $p['title']; ?></td>
                            <td style="padding: 1rem;"><?php echo $p['seller_name']; ?></td>
                            <td style="padding: 1rem;"><?php echo formatPrice($p['price']); ?></td>
                            <td style="padding: 1rem;">
                                <a href="manage_cars.php?approve=<?php echo $p['id']; ?>" class="btn btn-primary" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">Approve Now</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top: 1rem; text-align: center;">
            <a href="manage_cars.php" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">View all pending cars <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>

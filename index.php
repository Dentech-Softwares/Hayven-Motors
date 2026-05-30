<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$brand = isset($_GET['brand']) ? sanitizeInput($_GET['brand']) : '';
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;

$query = "
    SELECT cars.*, (SELECT image_path FROM car_images WHERE car_id = cars.id LIMIT 1) as main_image 
    FROM cars 
    WHERE (status = 'approved' OR (status = 'sold' AND sold_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)))
";
$params = [];

if ($search) {
    $query .= " AND (title LIKE ? OR brand LIKE ? OR model LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($brand) {
    $query .= " AND brand = ?";
    $params[] = $brand;
}

if ($max_price > 0) {
    $query .= " AND price <= ?";
    $params[] = $max_price;
}

$query .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$cars = $stmt->fetchAll();

// Get brands for filter
$brands = $pdo->query("SELECT DISTINCT brand FROM cars WHERE status = 'approved'")->fetchAll(PDO::FETCH_COLUMN);

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Find Your Perfect Car with Hayven Motors</h1>
        <p>Premium car listings with professional "Selling on Behalf" services. Trusted by buyers and sellers across Kenya.</p>
        
        <form method="GET" action="" style="max-width: 800px; margin: 0 auto; display: flex; gap: 0.5rem; background: white; padding: 0.5rem; border-radius: 1rem; box-shadow: var(--shadow);">
            <div style="flex: 2; display: flex; align-items: center; padding: 0 1rem; border-right: 1px solid var(--border);">
                <i class="fas fa-search" style="color: var(--text-light); margin-right: 0.5rem;"></i>
                <input type="text" name="search" value="<?php echo $search; ?>" placeholder="Search by car, brand, model..." style="width: 100%; border: none; outline: none; padding: 0.5rem; font-size: 1rem;">
            </div>
            <div style="flex: 1; display: flex; align-items: center; padding: 0 1rem;">
                <select name="brand" style="width: 100%; border: none; outline: none; background: transparent; font-size: 1rem; cursor: pointer;">
                    <option value="">All Brands</option>
                    <?php foreach ($brands as $b): ?>
                        <option value="<?php echo $b; ?>" <?php if ($brand == $b) echo 'selected'; ?>><?php echo $b; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">Search</button>
        </form>
    </div>
</section>


<!-- Listings Section -->
<section style="padding: 4rem 0;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2>Recent Listings</h2>
            <p style="color: var(--text-light);"><?php echo count($cars); ?> cars found</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
            <?php foreach ($cars as $car): ?>
                <a href="car_details.php?id=<?php echo $car['id']; ?>" class="card" style="text-decoration: none; color: inherit;">
                    <div style="position: relative;">
                        <?php if ($car['main_image']): ?>
                            <img src="assets/images/<?php echo $car['main_image']; ?>" style="width: 100%; height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 100%; height: 200px; background-color: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8;">No Image</div>
                        <?php endif; ?>
                        <?php if ($car['status'] == 'sold'): ?>
                            <span class="badge badge-danger" style="position: absolute; top: 1rem; right: 1rem; box-shadow: var(--shadow);">SOLD</span>
                        <?php endif; ?>
                        <?php if ($car['listing_type'] == 'company_owned'): ?>
                            <span class="badge badge-success" style="position: absolute; top: 1rem; left: 1rem; box-shadow: var(--shadow);">Company Owned</span>
                        <?php else: ?>
                            <span class="badge badge-primary" style="position: absolute; top: 1rem; left: 1rem; box-shadow: var(--shadow);">Selling on Behalf</span>
                        <?php endif; ?>
                    </div>
                    
                    <div style="padding: 1.25rem;">
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem; font-weight: 700;"><?php echo $car['title']; ?></h3>
                        <div style="color: var(--primary); font-size: 1.25rem; font-weight: 800; margin-bottom: 1rem;">
                            <?php echo formatPrice($car['price']); ?>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; font-size: 0.875rem; color: var(--text-light);">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-calendar" style="color: var(--secondary);"></i>
                                <?php echo $car['year']; ?>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-tachometer-alt" style="color: var(--secondary);"></i>
                                <?php echo number_format($car['mileage']); ?> km
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-gas-pump" style="color: var(--secondary);"></i>
                                <?php echo $car['fuel_type']; ?>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-cog" style="color: var(--secondary);"></i>
                                <?php echo $car['transmission']; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding: 1rem 1.25rem; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.8rem; color: var(--text-light);">
                            <i class="fas fa-map-marker-alt"></i> Westlands, Nairobi
                        </span>
                        <span style="font-size: 0.8rem; font-weight: 600; color: var(--primary);">View Details <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            <?php endforeach; ?>
            
            <?php if (empty($cars)): ?>
                <div style="grid-column: 1/-1; padding: 6rem 0; text-align: center;">
                    <i class="fas fa-search" style="font-size: 4rem; color: #e2e8f0; margin-bottom: 1.5rem;"></i>
                    <h3 style="color: #64748b;">No matching cars found</h3>
                    <p style="color: #94a3b8; margin-top: 0.5rem;">Try adjusting your search filters or browse all cars.</p>
                    <a href="index.php" class="btn btn-outline" style="margin-top: 1.5rem;">Clear All Filters</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

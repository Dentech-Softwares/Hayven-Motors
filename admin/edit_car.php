<?php
require_once '../includes/auth.php';
requireRole(['admin', 'sales_manager', 'inventory_manager']);

$error = "";
$success = "";

if (!isset($_GET['id'])) {
    redirect('admin/manage_cars.php');
}

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    redirect('admin/manage_cars.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $brand = sanitizeInput($_POST['brand']);
    $model = sanitizeInput($_POST['model']);
    $year = (int)$_POST['year'];
    $price = (float)$_POST['price'];
    $mileage = (int)$_POST['mileage'];
    $fuel_type = sanitizeInput($_POST['fuel_type']);
    $transmission = sanitizeInput($_POST['transmission']);
    $description = sanitizeInput($_POST['description']);
    // Only admin and sales_manager can update status
    $status = hasRole(['admin', 'sales_manager']) ? sanitizeInput($_POST['status']) : $car['status'];

    if (empty($title) || empty($brand) || empty($model) || empty($price)) {
        $error = "Basic car details are required.";
    } else {
        $stmt = $pdo->prepare("UPDATE cars SET title = ?, brand = ?, model = ?, year = ?, price = ?, mileage = ?, fuel_type = ?, transmission = ?, description = ?, status = ? WHERE id = ?");
        if ($stmt->execute([$title, $brand, $model, $year, $price, $mileage, $fuel_type, $transmission, $description, $status, $id])) {
            $success = "Car listing updated successfully!";
            // Refresh car data
            $stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
            $stmt->execute([$id]);
            $car = $stmt->fetch();
        } else {
            $error = "Failed to update car listing.";
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container" style="max-width: 800px; margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Edit Car Listing (<?php echo $car['car_code']; ?>)</h2>
        <a href="manage_cars.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="card" style="padding: 2rem;">
        <?php if ($error): ?>
            <div class="badge badge-danger" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="badge badge-success" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Car Title</label>
                    <input type="text" name="title" value="<?php echo $car['title']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Brand</label>
                    <input type="text" name="brand" value="<?php echo $car['brand']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Model</label>
                    <input type="text" name="model" value="<?php echo $car['model']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Year</label>
                    <input type="number" name="year" value="<?php echo $car['year']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Price (KSh)</label>
                    <input type="number" name="price" value="<?php echo $car['price']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Mileage (km)</label>
                    <input type="number" name="mileage" value="<?php echo $car['mileage']; ?>" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Fuel Type</label>
                    <input type="text" name="fuel_type" value="<?php echo $car['fuel_type']; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Transmission</label>
                    <input type="text" name="transmission" value="<?php echo $car['transmission']; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Listing Status</label>
                <select name="status" required <?php echo !hasRole(['admin', 'sales_manager']) ? 'disabled' : ''; ?> style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem; background-color: <?php echo !hasRole(['admin', 'sales_manager']) ? 'var(--bg)' : 'white'; ?>;">
                    <option value="pending" <?php if ($car['status'] == 'pending') echo 'selected'; ?>>Pending Approval</option>
                    <option value="approved" <?php if ($car['status'] == 'approved') echo 'selected'; ?>>Approved / Live</option>
                    <option value="sold" <?php if ($car['status'] == 'sold') echo 'selected'; ?>>Sold</option>
                </select>
                <?php if (!hasRole(['admin', 'sales_manager'])): ?><input type="hidden" name="status" value="<?php echo $car['status']; ?>"><?php endif; ?>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Description</label>
                <textarea name="description" rows="5" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;"><?php echo $car['description']; ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem;">Save Changes</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
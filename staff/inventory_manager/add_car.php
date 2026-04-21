<?php
require_once '../../includes/auth.php';
requireRole(['admin', 'inventory_manager', 'seller']);

$error = "";
$success = "";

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
    $listing_type = isset($_POST['listing_type']) ? sanitizeInput($_POST['listing_type']) : 'on_behalf';
    $seller_id = $_SESSION['user_id'];
    $car_code = "HM" . time();

    if (empty($title) || empty($brand) || empty($model) || empty($price)) {
        $error = "Basic car details are required.";
    } else {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO cars (car_code, seller_id, title, brand, model, year, price, mileage, fuel_type, transmission, description, listing_type, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$car_code, $seller_id, $title, $brand, $model, $year, $price, $mileage, $fuel_type, $transmission, $description, $listing_type]);
            $car_id = $pdo->lastInsertId();

            // Handle images
            if (isset($_FILES['images'])) {
                $upload_dir = "../../assets/images/";
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

                foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                    if ($_FILES['images']['error'][$key] == 0) {
                        $filename = time() . "_" . $_FILES['images']['name'][$key];
                        $target_path = $upload_dir . $filename;
                        if (move_uploaded_file($tmp_name, $target_path)) {
                            $stmt = $pdo->prepare("INSERT INTO car_images (car_id, image_path) VALUES (?, ?)");
                            $stmt->execute([$car_id, $filename]);
                        }
                    }
                }
            }
            $pdo->commit();
            $success = "Car listing submitted successfully and is pending approval!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error adding car: " . $e->getMessage();
        }
    }
}

require_once '../../includes/header.php';
?>

<div class="container" style="max-width: 800px; margin-top: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Add New Car Listing</h2>
        <a href="dashboard.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="card" style="padding: 2rem;">
        <?php if ($error): ?>
            <div class="badge badge-danger" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="badge badge-success" style="width: 100%; padding: 0.75rem; margin-bottom: 1rem; border-radius: 0.5rem;"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Car Title</label>
                    <input type="text" name="title" required placeholder="e.g. 2018 Toyota Prado" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Brand</label>
                    <input type="text" name="brand" required placeholder="e.g. Toyota" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Model</label>
                    <input type="text" name="model" required placeholder="e.g. Prado" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Year</label>
                    <input type="number" name="year" required min="1900" max="<?php echo date('Y'); ?>" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Price (KSh)</label>
                    <input type="number" name="price" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Fuel Type</label>
                    <select name="fuel_type" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                        <option value="Petrol">Petrol</option>
                        <option value="Diesel">Diesel</option>
                        <option value="Electric">Electric</option>
                        <option value="Hybrid">Hybrid</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Mileage (km)</label>
                    <input type="number" name="mileage" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Listing Type</label>
                    <select name="listing_type" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                        <option value="on_behalf">Selling on Behalf</option>
                        <option value="company_owned">Company Owned (Hayven Motors)</option>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Transmission</label>
                    <select name="transmission" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
                        <option value="Automatic">Automatic</option>
                        <option value="Manual">Manual</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Description</label>
                <textarea name="description" rows="4" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;"></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Car Images (Multiple)</label>
                <input type="file" name="images[]" multiple accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">Submit Listing</button>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

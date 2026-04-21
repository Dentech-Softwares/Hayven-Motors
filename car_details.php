<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT cars.*, users.name as seller_name, users.phone as seller_phone FROM cars JOIN users ON cars.seller_id = users.id WHERE cars.id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) redirect('index.php');

$stmt = $pdo->prepare("SELECT image_path FROM car_images WHERE car_id = ?");
$stmt->execute([$id]);
$images = $stmt->fetchAll(PDO::FETCH_COLUMN);

require_once 'includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <nav style="margin-bottom: 2rem;">
        <a href="index.php" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;"><i class="fas fa-arrow-left"></i> Back to Browse</a>
    </nav>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2.5rem; margin-bottom: 4rem;">
        <!-- Left: Images & Description -->
        <div>
            <div style="position: relative; margin-bottom: 1rem;">
                <?php if ($images): ?>
                    <img id="main-car-image" src="assets/images/<?php echo $images[0]; ?>" style="width: 100%; height: 500px; object-fit: cover; border-radius: 1rem; box-shadow: var(--shadow);">
                <?php else: ?>
                    <div style="width: 100%; height: 500px; background-color: #f1f5f9; display: flex; align-items: center; justify-content: center; border-radius: 1rem; color: #94a3b8;">No images available</div>
                <?php endif; ?>
                
                <div style="position: absolute; top: 1.5rem; left: 1.5rem; display: flex; gap: 0.5rem;">
                    <?php if ($car['listing_type'] == 'company_owned'): ?>
                        <span class="badge badge-success" style="padding: 0.5rem 1rem; font-size: 0.8rem; box-shadow: var(--shadow);">Company Owned</span>
                    <?php else: ?>
                        <span class="badge badge-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem; box-shadow: var(--shadow);">Selling on Behalf</span>
                    <?php endif; ?>
                    <?php if ($car['status'] == 'sold'): ?>
                        <span class="badge badge-danger" style="padding: 0.5rem 1rem; font-size: 0.8rem; box-shadow: var(--shadow);">SOLD</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (count($images) > 1): ?>
                <div style="display: flex; gap: 1rem; margin-bottom: 2.5rem; overflow-x: auto; padding: 0.5rem 0;">
                    <?php foreach ($images as $img): ?>
                        <img src="assets/images/<?php echo $img; ?>" onclick="document.getElementById('main-car-image').src=this.src" style="width: 100px; height: 70px; object-fit: cover; border-radius: 0.5rem; cursor: pointer; transition: transform 0.2s; border: 2px solid transparent;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" onclick="this.style.borderColor='var(--primary)'">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="card" style="padding: 2.5rem;">
                <h2 style="margin-bottom: 1.5rem; font-size: 1.75rem;">Vehicle Overview</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 2rem; margin-bottom: 2.5rem;">
                    <div>
                        <div style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 0.25rem;">Brand & Model</div>
                        <div style="font-weight: 700;"><?php echo $car['brand'] . " " . $car['model']; ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 0.25rem;">Year of Manufacture</div>
                        <div style="font-weight: 700;"><?php echo $car['year']; ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 0.25rem;">Mileage</div>
                        <div style="font-weight: 700;"><?php echo number_format($car['mileage']); ?> km</div>
                    </div>
                    <div>
                        <div style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 0.25rem;">Fuel Type</div>
                        <div style="font-weight: 700;"><?php echo $car['fuel_type']; ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 0.25rem;">Transmission</div>
                        <div style="font-weight: 700;"><?php echo $car['transmission']; ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 0.25rem;">Listing ID</div>
                        <div style="font-weight: 700;"><?php echo $car['car_code']; ?></div>
                    </div>
                </div>

                <h3 style="margin-bottom: 1rem; font-size: 1.25rem;">Description</h3>
                <p style="color: var(--text-light); line-height: 1.8; white-space: pre-line;">
                    <?php echo $car['description'] ?: 'No description provided for this vehicle.'; ?>
                </p>
            </div>
        </div>

        <!-- Right: Pricing & Enquiry -->
        <div style="position: sticky; top: 100px; height: fit-content;">
            <div class="card" style="padding: 2rem; margin-bottom: 2rem; border-top: 4px solid var(--primary);">
                <div style="font-size: 2rem; font-weight: 800; color: var(--primary); margin-bottom: 0.5rem;">
                    <?php echo formatPrice($car['price']); ?>
                </div>
                <div style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 2rem;">Fixed Price, inclusive of taxes</div>
                
                <div style="margin-bottom: 2rem; padding: 1rem; background: #eff6ff; border-radius: 0.75rem;">
                    <div style="font-weight: 700; font-size: 0.95rem; margin-bottom: 0.5rem; color: #1e40af;">Seller Information</div>
                    <div style="font-size: 0.9rem; color: #1e40af; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                        <i class="fas fa-user"></i> <?php echo $car['seller_name']; ?>
                    </div>
                    <div style="font-size: 0.9rem; color: #1e40af; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-phone"></i> <?php echo $car['seller_phone']; ?>
                    </div>
                </div>

                <div style="margin-bottom: 2rem; padding: 1rem; background: #fffbeb; border-radius: 0.75rem;">
                    <div style="font-weight: 700; font-size: 0.95rem; margin-bottom: 0.5rem; color: #92400e;">Hayven Motors Official</div>
                    <div style="font-size: 0.9rem; color: #92400e; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                        <i class="fas fa-phone"></i> 0720601394 / 0101965519
                    </div>
                    <div style="font-size: 0.9rem; color: #92400e; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-map-marker-alt"></i> Westlands, Nairobi
                    </div>
                </div>

                <?php if ($car['status'] != 'sold'): ?>
                    <?php if (isLoggedIn()): ?>
                        <?php if (isset($_GET['success']) && $_GET['success'] == 'enquiry_sent'): ?>
                            <div class="badge badge-success" style="width: 100%; padding: 1rem; text-align: center; border-radius: 0.75rem;">Enquiry sent successfully!</div>
                        <?php else: ?>
                            <form method="POST" action="messaging/send_message.php">
                                <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.9rem;">Send an Enquiry</label>
                                    <textarea name="message" rows="4" placeholder="I'm interested in this car. Is it still available?" required style="width: 100%; padding: 1rem; border: 1px solid var(--border); border-radius: 0.75rem; font-size: 0.9rem;"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">Send Message</button>
                            </form>
                        <?php endif; ?>
                    <?php else: ?>
                        <div style="text-align: center;">
                            <p style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 1rem;">Log in to send an enquiry to the seller.</p>
                            <a href="auth/login.php" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem;">Log in to Message</a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="badge badge-danger" style="width: 100%; padding: 1rem; text-align: center; font-size: 1rem; border-radius: 0.75rem;">THIS CAR IS SOLD</div>
                <?php endif; ?>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button class="btn btn-outline" style="flex: 1; justify-content: center;"><i class="fas fa-share-alt"></i> Share</button>
                <button class="btn btn-outline" style="flex: 1; justify-content: center;"><i class="far fa-heart"></i> Save</button>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

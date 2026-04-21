<?php
require_once 'config/db.php';

try {
    // Check if column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM cars LIKE 'listing_type'");
    $exists = $stmt->fetch();

    if (!$exists) {
        $pdo->exec("ALTER TABLE cars ADD COLUMN listing_type ENUM('on_behalf', 'company_owned') DEFAULT 'on_behalf' AFTER description");
        echo "<h2>Success! Column 'listing_type' added to 'cars' table.</h2>";
    } else {
        echo "<h2>The column 'listing_type' already exists in the 'cars' table.</h2>";
    }
    
    echo "<p><a href='index.php'>Back to Home</a></p>";
} catch (PDOException $e) {
    echo "<h2>Error updating database:</h2>";
    echo "<p style='color: red;'>" . $e->getMessage() . "</p>";
}
?>

<?php
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_id = $_SESSION['user_id'];
    $car_id = (int)$_POST['car_id'];
    $message = sanitizeInput($_POST['message']);

    // Get car's seller
    $stmt = $pdo->prepare("SELECT seller_id FROM cars WHERE id = ?");
    $stmt->execute([$car_id]);
    $car = $stmt->fetch();

    if ($car) {
        $receiver_id = $car['seller_id'];
        
        // Also notify support/admin? The requirement says "Messages visible to Admin, Support, Seller"
        // In our table schema, we store sender and receiver. 
        // We'll treat receiver as the primary contact (Seller), but Admin/Support can see all in their panels.
        
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, car_id, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$sender_id, $receiver_id, $car_id, $message])) {
            header("Location: ../car_details.php?id=$car_id&success=enquiry_sent");
            exit();
        }
    }
}
header("Location: ../index.php");
exit();
?>

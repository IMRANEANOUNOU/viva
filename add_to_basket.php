<?php
require_once 'session_check.php';
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = $_POST['product_id'] ?? null;
    $userId = $_SESSION['user_id'] ?? null;

    // Input validation
    if (empty($productId) || !is_numeric($productId)) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
        exit();
    }

    if (empty($userId)) {
        echo json_encode(['success' => false, 'message' => 'User not logged in.']);
        exit();
    }

    try {
        // Check if product already exists in basket
        $stmt = $pdo->prepare("SELECT id, quantity FROM basket WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingItem) {
            // Update quantity
            $stmt = $pdo->prepare("UPDATE basket SET quantity = quantity + 1 WHERE id = ?");
            $success = $stmt->execute([$existingItem['id']]);
        } else {
            // Add new item
            $stmt = $pdo->prepare("INSERT INTO basket (user_id, product_id, quantity) VALUES (?, ?, 1)");
            $success = $stmt->execute([$userId, $productId]);
        }

        echo json_encode(['success' => $success]);
    } catch (PDOException $e) {
        error_log("Database error adding to basket: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again later.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
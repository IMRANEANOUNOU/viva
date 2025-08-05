<?php
require_once 'session_check.php';
require_once 'config.php';

$successMsg = '';
$errorMsg = '';

// Show success message if redirected from checkout
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $successMsg = "Your order has been placed successfully! You'll receive a confirmation email shortly.";
}

// Fetch user's orders
$userId = $_SESSION['user_id'] ?? null;
$orders = [];

if ($userId) {
    try {
        $stmt = $pdo->prepare("SELECT id, order_details, total_price, created_at, status FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database error fetching orders: " . $e->getMessage());
        $errorMsg = "Error loading your orders. Please try again later.";
    }
}
//colors dyal status

// Fetch user details for the sidebar
$userDetails = [];
if ($userId) {
    try {
        $stmt = $pdo->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $userDetails = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database error fetching user details: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        main {
            padding-left: 280px;
            padding: 2rem;
            margin-left: 280px;
        }

        .orders-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .orders-header {
            margin-bottom: 2rem;
        }

        .orders-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--primary-green);
        }

        .order-card {
            background: var(--bg-secondary);
            border-radius: 0.5rem;
            box-shadow: var(--shadow-md);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-light);
        }

        .order-id {
            font-weight: 600;
            color: var(--primary-green);
        }

        .order-date {
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        .order-total {
            font-weight: 600;
            color: var(--secondary-green);
        }

        .order-items {
            margin-top: 1rem;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px dashed var(--border-light);
        }

        .item-name {
            flex: 2;
        }

        .item-quantity {
            flex: 1;
            text-align: center;
        }

        .item-price {
            flex: 1;
            text-align: right;
        }

        .empty-orders {
            text-align: center;
            padding: 3rem;
            color: var(--text-secondary);
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #ef4444;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #059669;
            border: 1px solid #10b981;
        }

        /* responsivity */
        /* Tablet screens */
        @media (max-width: 770px) {
            main {
                margin-left: 220px;
                padding: 1.5rem;
            }
        }

        /* Phone screens */
        @media (max-width: 768px) {
            main {
                margin-left: 0;
                /* remove sidebar offset */
                padding: 1rem;
            }

            .orders-title {
                font-size: 1.5rem;
                text-align: center;
            }

            .order-card {
                padding: 1rem;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .order-items {
                font-size: 0.9rem;
            }

            .order-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.25rem;
            }

            .item-quantity,
            .item-price {
                text-align: left;
            }

            .empty-orders {
                padding: 2rem 1rem;
                font-size: 0.95rem;
            }

            .checkout-btn {
                width: 100%;
                /* full width button for mobile */
                text-align: center;
                background: var(--accent-orange);
                color: #fff;
                padding: 0.75rem;
                border-radius: 0.375rem;
                text-decoration: none;
                font-weight: 600;
                transition: background 0.2s ease;
            }

            .checkout-btn:hover {
                background: var(--light-orange);
            }
        }

        .order-status {
            font-weight: 600;
            color: #2563eb;
            /* blue */
            margin-top: 0.5rem;
        }
    </style>
</head>

<body>
    <?php include "sidebar.php" ?>

    <main>
        <div class="orders-container">
            <div class="orders-header">
                <h1 class="orders-title">Your Orders</h1>
                <?php if (!empty($successMsg)): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($successMsg); ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($errorMsg)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($errorMsg); ?>
                    </div>
                <?php endif; ?>
            </div>


            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order):
                    $items = json_decode($order['order_details'], true);
                    // Ensure $items is an array even if json_decode fails or returns null
                    if (!is_array($items)) {
                        $items = [];
                    }
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <span class="order-id">Order #<?php echo htmlspecialchars($order['id']); ?></span>
                                <span
                                    class="order-date"><?php echo htmlspecialchars(date('M j, Y \a\t g:i a', strtotime($order['created_at']))); ?></span>
                            </div>
                            <div class="order-total">Total:
                                $<?php echo htmlspecialchars(number_format($order['total_price'], 2)); ?></div>


                            <div class="order-status" style="color: <?php
                            $statusColor = match ($order['status']) {
                                'processing' => '#3b82f6',
                                'confirmed' => '#16a34a',
                                default => '#6b7280',
                            };
                            echo $statusColor;
                            ?>;">
                                Status: <strong><?php echo htmlspecialchars($order['status']); ?></strong>
                            </div>

                        </div>

                        <div class="order-items">
                            <?php if (!empty($items)): ?>
                                <?php foreach ($items as $item): ?>
                                    <div class="order-item">
                                        <span class="item-name"><?php echo htmlspecialchars($item['name'] ?? 'N/A'); ?></span>
                                        <span class="item-quantity"><?php echo htmlspecialchars($item['quantity'] ?? 0); ?> ×</span>
                                        <span
                                            class="item-price">$<?php echo htmlspecialchars(number_format($item['price'] ?? 0, 2)); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="order-item">
                                    <span class="item-name">No items found for this order.</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-orders">
                    <p>You haven't placed any orders yet</p>
                    <a href="products.php" class="checkout-btn" style="margin-top: 1rem; display: inline-block;">Browse
                        Products</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>
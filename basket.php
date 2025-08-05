<?php
require_once 'session_check.php';
require_once 'config.php';

$error = '';
$successMsg = '';

// Handle AJAX requests for quantity updates or item removal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $userId = $_SESSION['user_id'] ?? null;

    if (empty($userId)) {
        echo json_encode(['success' => false, 'message' => 'User not logged in.']);
        exit();
    }

    $itemId = $_POST['item_id'] ?? null;
    $quantity = $_POST['quantity'] ?? null;
    $action = $_POST['action'];

    try {
        if ($action === 'update_quantity') {
            if (empty($itemId) || !is_numeric($itemId)) {
                echo json_encode(['success' => false, 'message' => 'Invalid item ID.']);
                exit();
            }
            if (empty($quantity) || !is_numeric($quantity) || $quantity < 1) {
                echo json_encode(['success' => false, 'message' => 'Invalid quantity.']);
                exit();
            }
            $stmt = $pdo->prepare("UPDATE basket SET quantity = ? WHERE id = ? AND user_id = ?");
            $success = $stmt->execute([$quantity, $itemId, $userId]);
            echo json_encode(['success' => $success]);
        } elseif ($action === 'remove_item') {
            if (empty($itemId) || !is_numeric($itemId)) {
                echo json_encode(['success' => false, 'message' => 'Invalid item ID.']);
                exit();
            }
            $stmt = $pdo->prepare("DELETE FROM basket WHERE id = ? AND user_id = ?");
            $success = $stmt->execute([$itemId, $userId]);
            echo json_encode(['success' => $success]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        }
    } catch (PDOException $e) {
        error_log("Database error in basket update: " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again later.']);
    }
    exit();
}

// Fetch basket items
$userId = $_SESSION['user_id'] ?? null;
$basketItems = [];
$total = 0;
$orderDetails = [];

if ($userId) {
    try {
        $stmt = $pdo->prepare("SELECT b.id, b.product_id, b.quantity, p.name, p.price, p.image_url 
                               FROM basket b 
                               JOIN products p ON b.product_id = p.id 
                               WHERE b.user_id = ?");
        $stmt->execute([$userId]);
        $basketItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($basketItems as $item) {
            $total += $item['price'] * $item['quantity'];
            $orderDetails[] = [
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity']
            ];
        }
    } catch (PDOException $e) {
        error_log("Database error fetching basket items: " . $e->getMessage());
        $error = "Error loading your basket. Please try again later.";
    }
}

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout_submit'])) {
    if (empty($basketItems)) {
        $error = "Your basket is empty. Please add some products before checking out.";
    } else {
        try {
            // Get user details from database
            $stmt = $pdo->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                throw new Exception("User not found.");
            }

            $pdo->beginTransaction();

            // Create order with user information
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, customer_email, customer_phone, order_details, total_price) 
                                  VALUES (?, ?, ?, ?, ?, ?)");
            $orderDetailsJson = json_encode($orderDetails);
            $stmt->execute([
                $userId,
                $user['full_name'],
                $user['email'],
                $user['phone'] ?? null,
                $orderDetailsJson,
                $total
            ]);

            // Clear basket
            $stmt = $pdo->prepare("DELETE FROM basket WHERE user_id = ?");
            $stmt->execute([$userId]);

            $pdo->commit();

            // Prepare order details for email
            $orderItems = "";
            foreach ($orderDetails as $item) {
                $orderItems .= "- {$item['name']} (Qty: {$item['quantity']}) - $" . number_format($item['price'], 2) . " each\n";
            }


            // Redirect to orders page
            header("Location: orders.php?success=1");
            exit();

        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error processing order: " . $e->getMessage());
            $error = "Error processing your order. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basket - Viva Organics</title>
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

        /* Basket Styles */
        .basket-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .basket-header {
            margin-bottom: 2rem;
        }

        .basket-title {
            font-size: 1.875极市;
            font-weight: 700;
            color: var(--primary-green);
        }

        .basket-items {
            background: var(--bg-secondary);
            border-radius: 0.5rem;
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }

        .basket-item {
            display: flex;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-light);
            align-items: center;
        }

        .basket-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 0.25rem;
            margin-right: 1.5rem;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .item-price {
            color: var(--secondary-green);
            font-weight: 600;
        }

        .item-total {
            font-weight: 600;
            margin-right: 1rem;
            min-width: 80px;
            text-align: right;
        }

        .item-quantity {
            display: flex;
            align-items: center;
            极市margin-right: 2rem;
        }

        .quantity-btn {
            background: var(--bg-primary);
            border: 1px solid var(--border-light);
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: 600;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            margin: 0 0.5rem;
            border: 1px solid var(--border-light);
            padding: 0.25rem;
        }

        .remove-btn {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            font-weight: 600;
            margin-left: 10px;
        }

        .basket-summary {
            margin-top: 2rem;
            background: var(--bg-secondary);
            padding: 1.5rem;
            border-radius: 0.5rem;
            box-shadow: var(--shadow-md);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-weight: 600;
            color: var(--text-secondary);
        }

        .total-amount {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--secondary-green);
        }

        .checkout-btn {
            background: var(--accent-orange);
            color: white;
            border: none;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.375rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .checkout-btn:hover {
            background: var(--light-orange);
        }

        .empty-basket {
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




        @media (max-width: 768px) {
            main {
                margin-left: 0;
                /* remove sidebar offset */
                padding: 1rem;
                /* smaller padding */
            }

            .basket-container {
                max-width: 100%;
                /* allow full width */
            }

            .basket-item {
                flex-direction: column;
                /* stack content vertically */
                align-items: flex-start;
                gap: 1rem;
            }

            .item-image {
                margin-right: 0;
                margin-bottom: 0.5rem;
                width: 100%;
                /* make image responsive */
                height: auto;
                max-height: 200px;
                object-fit: contain;
            }

            .item-details {
                width: 100%;
                /* take full width */
            }

            .item-quantity {
                margin: 1rem 0;
            }

            .item-total,
            .remove-btn {
                align-self: flex-end;
                /* align on right side */
            }

            .basket-summary {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .checkout-btn {
                width: 100%;
                /* button full width */
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <?php include "sidebar.php" ?>

    <main>
        <div class="basket-container">
            <div class="basket-header">
                <h1 class="basket-title">Your Basket</h1>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (count($basketItems) > 0): ?>
                <div class="basket-items">
                    <?php foreach ($basketItems as $item): ?>
                        <div class="basket-item" data-item-id="<?php echo $item['id']; ?>">
                            <img src="<?php echo htmlspecialchars($item['image_url'] ?? 'images/placeholder.jpg'); ?>"
                                alt="<?php echo htmlspecialchars($item['name']); ?>" class="item-image">
                            <div class="item-details">
                                <h3 class="item-name"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <span class="item-price">$<?php echo number_format($item['price'], 2); ?></span>
                            </div>
                            <div class="item-quantity">
                                <button class="quantity-btn minus" data-item-id="<?php echo $item['id']; ?>">-</button>
                                <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1"
                                    data-item-id="<?php echo $item['id']; ?>">
                                <button class="quantity-btn plus" data-item-id="<?php echo $item['id']; ?>">+</button>
                            </div>
                            <span class="item-total">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                            <button class="remove-btn" data-item-id="<?php echo $item['id']; ?>">Remove</button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="basket-summary">
                    <span class="total-label">Total:</span>
                    <span class="total-amount">$<?php echo number_format($total, 2); ?></span>
                    <form method="POST" action="basket.php">
                        <button type="submit" name="checkout_submit" class="checkout-btn">Proceed to Checkout</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="empty-basket">
                    <p>Your basket is empty</p>
                    <a href="products.php" class="checkout-btn" style="margin-top: 1rem; display: inline-block;">Browse
                        Products</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>

        // Quantity and remove button functionality
        document.querySelectorAll('.quantity-btn.minus').forEach(button => {
            button.addEventListener('click', function () {
                const itemId = this.dataset.itemId;
                const input = this.nextElementSibling;
                let newQuantity = parseInt(input.value) - 1;
                if (newQuantity < 1) newQuantity = 1;
                updateQuantity(itemId, newQuantity);
            });
        });

        document.querySelectorAll('.quantity-btn.plus').forEach(button => {
            button.addEventListener('click', function () {
                const itemId = this.dataset.itemId;
                const input = this.previousElementSibling;
                let newQuantity = parseInt(input.value) + 1;
                updateQuantity(itemId, newQuantity);
            });
        });

        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function () {
                const itemId = this.dataset.itemId;
                let newQuantity = parseInt(this.value);
                if (isNaN(newQuantity) || newQuantity < 1) {
                    newQuantity = 1;
                    this.value = 1;
                }
                updateQuantity(itemId, newQuantity);
            });
        });

        document.querySelectorAll('.remove-btn').forEach(button => {
            button.addEventListener('click', function () {
                const itemId = this.dataset.itemId;
                if (confirm('Are you sure you want to remove this item?')) {
                    removeItem(itemId);
                }
            });
        });

        function updateQuantity(itemId, newQuantity) {
            fetch('basket.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=update_quantity&item_id=${itemId}&quantity=${newQuantity}`
            })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert('Error updating quantity');
                    }
                    location.reload();
                });
        }

        function removeItem(itemId) {
            fetch('basket.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=remove_item&item_id=${itemId}`
            })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert('Error removing item');
                    }
                    location.reload();
                });
        }
    </script>
</body>

</html>
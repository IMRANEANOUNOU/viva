<?php
require_once 'session_check.php';
require_once 'config.php';

// Check if user is admin (you'll need to implement this in your session_check.php)
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// Handle order actions (confirm or delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['order_id'])) {
        $order_id = (int) $_POST['order_id'];
        $action = $_POST['action'];

        try {
            if ($action === 'confirm') {
                // Update order status to confirmed
                $stmt = $pdo->prepare("UPDATE orders SET status = 'confirmed' WHERE id = ?");
                $stmt->execute([$order_id]);
                $success = "Order #$order_id has been confirmed successfully.";
            } elseif ($action === 'delete') {
                // Delete the order
                $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
                $stmt->execute([$order_id]);
                $success = "Order #$order_id has been deleted successfully.";
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            $error = "Error processing order action. Please try again later.";
        }
    }
}

// Fetch all orders with user information
$orders = [];
$statusFilter = $_GET['status'] ?? ''; // Get status from URL
try {
    $sql = "
        SELECT o.*, u.full_name, u.email, u.phone
        FROM orders o
        JOIN users u ON o.user_id = u.id
    ";

    // Add WHERE clause if a status filter is selected
    $params = [];
    if ($statusFilter && in_array($statusFilter, ['processing', 'confirmed'])) {
        $sql .= " WHERE o.status = ?";
        $params[] = $statusFilter;
    }

    $sql .= " ORDER BY o.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error fetching orders: " . $e->getMessage());
    $error = "Error loading orders. Please try again later.";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Viva Organics</title>
    <style>
        :root {
            --primary-green: #2d5016;
            --secondary-green: #4b9619;
            --accent-orange: #f06c00;
            --light-orange: #ff7420;
            --bg-primary: #fafafa;
            --bg-secondary: #ffffff;
            --text-primary: #1a1a1a;
            --text-secondary: #6b7280;
            --border-light: #e5e7eb;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --success-green: #10b981;
            --danger-red: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            padding: 20px;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-light);
        }

        .admin-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--primary-green);
        }

        .back-link {
            color: var(--secondary-green);
            text-decoration: none;
            font-weight: 500;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .orders-table {
            width: 100%;
            background: var(--bg-secondary);
            border-radius: 0.5rem;
            box-shadow: var(--shadow-md);
            overflow: hidden;
            border-collapse: collapse;
        }

        .orders-table th,
        .orders-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-light);
        }

        .orders-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .orders-table tr:last-child td {
            border-bottom: none;
        }

        .orders-table tr:hover {
            background-color: #f9f9f9;
        }

        .order-details {
            max-width: 300px;
        }

        .order-items {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .order-items li {
            padding: 0.25rem 0;
            border-bottom: 1px dashed #eee;
        }

        .order-items li:last-child {
            border-bottom: none;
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
            color: #065f46;
            border: 1px solid #10b981;
        }

        .no-orders {
            text-align: center;
            padding: 2rem;
            color: var(--text-secondary);
        }

        .search-bar {
            width: 300px;
            padding: 8px 12px;
            margin-bottom: 15px;
            font-size: 16px;
            border: 1px solid var(--border-light);
            border-radius: 0.375rem;
            background-color: var(--bg-secondary);
        }

        .search-bar:focus {
            outline: none;
            border-color: var(--secondary-green);
            box-shadow: 0 0 0 3px rgba(75, 150, 25, 0.1);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-confirm {
            background-color: var(--success-green);
            color: white;
        }

        .btn-confirm:hover {
            background-color: #059669;
            transform: translateY(-1px);
        }

        .btn-delete {
            background-color: var(--danger-red);
            color: white;
        }

        .btn-delete:hover {
            background-color: #dc2626;
            transform: translateY(-1px);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-processing {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-confirmed {
            background-color: #d1fae5;
            color: #065f46;
        }

        .actions-column {
            min-width: 150px;
        }

        @media (max-width: 768px) {
            .admin-container {
                padding: 10px;
            }

            .orders-table {
                font-size: 0.875rem;
            }

            .orders-table th,
            .orders-table td {
                padding: 0.5rem;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.25rem;
            }

            .btn {
                padding: 0.375rem 0.75rem;
                font-size: 0.75rem;
            }
        }
    </style>
</head>

<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1 class="admin-title">Admin Panel - User Orders</h1>
            <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (count($orders) > 0): ?>
            <form method="GET" style="margin-bottom: 1rem;">
                <label for="status">Filter by status:</label>
                <select name="status" id="status" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="processing" <?php if ($statusFilter == 'processing')
                        echo 'selected'; ?>>processing</option>
                    <option value="confirmed" <?php if ($statusFilter == 'confirmed')
                        echo 'selected'; ?>>Confirmed</option>
                </select>
            </form>

            <table class="orders-table" id="ordersTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Order Details</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th class="actions-column">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['email']); ?></td>
                            <td><?php echo htmlspecialchars($order['phone'] ?? 'N/A'); ?></td>
                            <td class="order-details">
                                <?php
                                $orderDetails = json_decode($order['order_details'], true);
                                if (is_array($orderDetails)): ?>
                                    <ul class="order-items">
                                        <?php foreach ($orderDetails as $item): ?>
                                            <li>
                                                <?php echo htmlspecialchars($item['name']); ?>
                                                (Qty: <?php echo $item['quantity']; ?>) -
                                                $<?php echo number_format($item['price'], 2); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <?php echo htmlspecialchars($order['order_details']); ?>
                                <?php endif; ?>
                            </td>
                            <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                            <td>
                                <?php
                                $status = $order['status'] ?? 'processing';
                                $statusClass = $status === 'confirmed' ? 'status-confirmed' : 'status-processing';
                                ?>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></td>
                            <td class="actions-column">
                                <div class="action-buttons">
                                    <?php if (($order['status'] ?? 'processing') !== 'confirmed'): ?>
                                        <form method="POST" style="display: inline;"
                                            onsubmit="return confirm('Are you sure you want to confirm this order?');">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <input type="hidden" name="action" value="confirm">
                                            <button type="submit" class="btn btn-confirm">Confirm</button>
                                        </form>
                                    <?php endif; ?>

                                    <form method="POST" style="display: inline;"
                                        onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.');">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <button type="submit" class="btn btn-delete">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-orders">
                <p>No orders found.</p>
            </div>
        <?php endif; ?>
    </div>

    <script>


        // Auto-hide success/error messages after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }, 1000);
        });
    </script>
</body>

</html>
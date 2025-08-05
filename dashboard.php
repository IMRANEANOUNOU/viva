<?php
require_once 'session_check.php';
require_once 'config.php';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Viva Organics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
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
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }


        main {
            margin-left: 280px;
            min-height: 100vh;
            padding: 2rem;
        }

        .dashboard-header {
            background: var(--bg-secondary);
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-light);
            position: relative;
            overflow: hidden;
        }

        .welcome-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-green), var(--secondary-green), var(--accent-orange));
        }

        .welcome-content h1 {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green), var(--accent-orange)) text;
            font-size: 2.5rem;
            -webkit-text-fill-color: transparent;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
        }

        .welcome-content p {
            font-size: 1.125rem;
            color: var(--text-secondary);
            font-weight: 400;

        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary-green), var(--accent-orange));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 600;
            box-shadow: var(--shadow-lg);
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: var(--bg-secondary);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-light);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .header-card {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            gap: 10px;
            width: ;
        }

        .svg-card {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            width: 48px;
            height: 48px;
            color: white;
        }

        .svg-card.products {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .svg-card.orders {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        .svg-card.profile {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .svg-card.basket {
            background: linear-gradient(135deg, var(--accent-orange), var(--light-orange));
        }

        .svg-card.admin-panel {
            background: linear-gradient(135deg, #3cff00ff, #7c3aed);
        }


        .card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .card p {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .card-action {
            display: inline-flex;
            align-items: center;
            color: white;
            font-weight: 500;
            box-shadow: var(--shadow-sm);
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border: none;
            text-decoration: none;
            border-radius: 8px;
        }

        .card-action:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, var(--secondary-green), var(--accent-orange));
        }

        .quick-stats {
            background: var(--bg-secondary);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-light);
        }

        .quick-stats h2 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
        }

        .stats-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stats-box div {
            text-align: center;
            padding: 1.5rem;
            border-radius: 12px;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border: 1px solid var(--border-light);

        }

        .Stats {
            font-size: 2rem;
            font-weight: 700;
            color: var(--secondary-green);
            margin-bottom: 0.5rem;
        }

        .Stats-comment {
            font-size: 0.875rem;
            color: var(--text-secondary);
            font-weight: 500;
        }




        /*Responsivity*/
        @media (max-width: 1024px) {

            .dashboard-header {
                padding: 1.5rem;
            }

            .welcome-content h1 {
                font-size: 2rem;
                /* shrink title */
            }

            .avatar {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
                /* stack cards vertically */
            }

            .stats-box {
                flex-direction: column;
                gap: 1rem;
            }

            .stats-box div {
                width: 100%;
            }
        }
    </style>

<body>



    <?php include "sidebar.php" ?>
    <main>
        <header class="dashboard-header">
            <div class="welcome-content">
                <div>
                    <h1>Welcome back <?php echo $user['full_name']; ?>!</h1>
                    <p>Ready to explore fresh organic products and manage your orders?</p>
                </div>
                <div class="avatar"><?php echo substr($user['full_name'], 0, 1); ?>
                </div>
            </div>
        </header>


        <div class="dashboard-cards">
            <!-- card 1 -->
            <div class="card">
                <div class="header-card">
                    <div class="svg-card products">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3>Browse Products</h3>
                </div>
                <p>Discover our wide selection of fresh, organic products sourced directly from local farms.</p>
                <a href="products.php" class="card-action">Explore Products
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <!-- card 2 -->

            <div class="card">
                <div class="header-card">
                    <div class="svg-card orders">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                    <h3>My Orders</h3>
                </div>
                <p>Track your current orders and view your complete order history with detailed information.</p>
                <a href="orders.php" class="card-action">View Orders
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <!-- card 3 -->

            <div class="card">
                <div class="header-card">
                    <div class="svg-card profile">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3>Profile Settings</h3>
                </div>
                <p>Update your personal information, preferences, and account settings.</p>
                <a href="profile.php" class="card-action">Edit Profile
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <!-- card 4 -->
            <div class="card">
                <div class="header-card">
                    <div class="svg-card basket">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4m1.6 8L5 3H3m4 10v6a1 1 0 001 1h10a1 1 0 001-1v-6M9 19v2m6-2v2">
                            </path>
                        </svg>
                    </div>
                    <h3>Shopping Basket</h3>
                </div>
                <p>Review items in your basket and proceed to checkout when you're ready.</p>
                <a href="basket.php" class="card-action">View Basket
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>


            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                <div class="card">
                    <div class="header-card">
                        <div class="svg-card admin-panel">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 10h16M4 14h10M4 18h6" />
                            </svg>
                        </div>
                        <h3>Admin Panel</h3>
                    </div>
                    <p>Review All orders that comes from Other Users.</p>
                    <a href="admin.php" class="card-action">See more
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            <?php endif; ?>
        </div>


        <!-- Quick Stats -->
        <div class="quick-stats">
            <h2>Quick Overview</h2>
            <div class="stats-box">
                <div>
                    <h1 class="Stats">150+</h1>
                    <p class="Stats-comment">Products Available</p>
                </div>

                <div>
                    <h1 class="Stats">24/7</h1>
                    <p class="Stats-comment">Customer Support</p>
                </div>

                <div>
                    <h1 class="Stats">100%</h1>
                    <p class="Stats-comment">Organic Certified</p>
                </div>

                <div>
                    <h1 class="Stats">Free</h1>
                    <p class="Stats-comment">Delivery Over $50</p>
                </div>
            </div>
        </div>

    </main>

</body>

</html>
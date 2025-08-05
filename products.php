<?php
require_once 'session_check.php';
require_once 'config.php';

// Fetch products
try {
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    // Log the error for debugging purposes
    error_log("Database error fetching products: " . $e->getMessage());
    // Display a user-friendly error message
    $products = []; // Ensure $products is an empty array to prevent errors in the loop
    echo "<p style=\"color: red;\">Error loading products. Please try again later.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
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

        /* Product Grid Styles */

        .page-header {
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 60px;
        }
        #overlay {
            display: none;
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
            padding: 5px;
            width: 160px;
            justify-content: center;
            font-weight: 600;
            white-space: nowrap;
            border-radius: 10px;
        }
        .notification{
            margin-right: 10px;
        }
        .page-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--primary-green);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: var(--bg-secondary);
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: contain;
        }

        .product-details {
            padding: 1.25rem;
        }

        .product-name {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .product-description {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .product-price {
            font-weight: 700;
            color: var(--secondary-green);
            font-size: 1.125rem;
        }

        .add-to-basket {
            background: var(--accent-orange);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .add-to-basket:hover {
            background: var(--light-orange);
        }


        /* responsivity */

        @media (max-width: 1024px) {


            .page-title {
                font-size: 1.5rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
                /* stack cards vertically */
            }

            .product-image {
                height: 160px;
                /* smaller image for mobile */
            }

            .product-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .add-to-basket {
                width: 100%;
                /* full width button on phones */
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <?php include "sidebar.php" ?>

    <main>
        <div class="page-header">
            <h1 class="page-title">Our Products</h1>
            <div id="overlay"> <svg class="notification" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor"> <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z" /> </svg>Added To Basket 
            </div>
        </div>

        <div class="products-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url'] ?? 'images/placeholder.jpg'); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                        <div class="product-details">
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <div class="product-footer">
                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                <button class="add-to-basket" data-product-id="<?php echo $product['id']; ?>">Add to
                                    Basket</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products available at the moment. Please check back later.</p>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Add to basket functionality
        document.querySelectorAll('.add-to-basket').forEach(button => {
            button.addEventListener('click', function () {
                const productId = this.getAttribute('data-product-id');

                fetch('add_to_basket.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `product_id=${productId}&action=add`
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('overlay').style.display = "flex";
                            setTimeout(function(){
                                document.getElementById('overlay').style.display = "none";
                            },700);
                        } else {
                            alert('Error adding product to basket: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An unexpected error occurred. Please try again.');
                    });
            });
        });
    </script>
</body>

</html>
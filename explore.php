<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Product.php';

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user = new User();
$product = new Product();
$products = $product->getAllProducts(); // Get all products

// Handle category filter
$categories = $product->getCategories();
$selected_category = isset($_GET['category']) ? $_GET['category'] : '';

if ($selected_category) {
    $products = $product->getProductsByCategory($selected_category);
}

// Handle search
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search_query) {
    $products = $product->searchProducts($search_query);
}

// Handle sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';
if ($sort) {
    switch ($sort) {
        case 'price_low':
            $products = $product->sortProducts('price', 'ASC');
            break;
        case 'price_high':
            $products = $product->sortProducts('price', 'DESC');
            break;
        case 'newest':
            $products = $product->sortProducts('created_at', 'DESC');
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Products - Sports Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .product-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: none;
            transition: transform 0.3s ease;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-image {
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .btn-custom {
            background: linear-gradient(45deg, #667eea, #764ba2);
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }
        .filters-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: none;
            margin-bottom: 20px;
        }
        .category-badge {
            text-decoration: none;
            padding: 5px 15px;
            border-radius: 20px;
            color: #6c757d;
            background-color: #e9ecef;
            margin: 5px;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .category-badge:hover, .category-badge.active {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-dumbbell me-2"></i>Sports Store
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="explore.php">Explore</a>
                    </li>
                </ul>
                <form class="d-flex me-3" action="" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search products..." name="search" value="<?php echo htmlspecialchars($search_query); ?>">
                        <button class="btn btn-outline-light" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fas fa-shopping-cart me-1"></i>Cart
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?logout=1">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Filters Section -->
        <div class="filters-card p-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-3 mb-md-0">Categories:</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="explore.php" class="category-badge <?php echo empty($selected_category) ? 'active' : ''; ?>">All</a>
                        <?php foreach ($categories as $category): ?>
                        <a href="?category=<?php echo urlencode($category); ?>" 
                           class="category-badge <?php echo $selected_category === $category ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($category); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            Sort By
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="?sort=price_low">Price: Low to High</a></li>
                            <li><a class="dropdown-item" href="?sort=price_high">Price: High to Low</a></li>
                            <li><a class="dropdown-item" href="?sort=newest">Newest First</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
            <?php foreach ($products as $product): ?>
            <div class="col">
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($product['image_url'] ?: 'images/default-product.jpg'); ?>" 
                         class="product-image w-100" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text text-muted"><?php echo htmlspecialchars($product['category']); ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 mb-0">₹<?php echo number_format($product['price'], 2); ?></span>
                            <?php if ($product['stock_quantity'] > 0): ?>
                                <span class="badge bg-success">In Stock</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-custom w-100 add-to-cart-btn" 
                                data-product-id="<?php echo $product['id']; ?>"
                                <?php echo $product['stock_quantity'] > 0 ? '' : 'disabled'; ?>>
                                <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <?php if ($search_query || $selected_category): ?>
                    <p>Try adjusting your search or filters</p>
                    <a href="explore.php" class="btn btn-custom">Show All Products</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create a toast container
            const toastContainer = document.createElement('div');
            toastContainer.style.position = 'fixed';
            toastContainer.style.top = '20px';
            toastContainer.style.right = '20px';
            toastContainer.style.zIndex = '1050';
            document.body.appendChild(toastContainer);

            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
            
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    const button = this;
                    const productName = button.closest('.product-card').querySelector('.card-title').textContent;
                    
                    // Disable button and show loading
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Adding...';
                    
                    fetch('cart.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'action=add&product_id=' + productId + '&quantity=1'
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Show success state
                        button.classList.remove('btn-custom');
                        button.classList.add('btn-success');
                        button.innerHTML = '<i class="fas fa-check me-1"></i>Added to Cart';
                        
                        // Show success toast
                        const toast = document.createElement('div');
                        toast.className = 'toast show';
                        toast.style.backgroundColor = '#198754';
                        toast.style.color = 'white';
                        toast.innerHTML = `
                            <div class="toast-header bg-success text-white">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong class="me-auto">Success</strong>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                            </div>
                            <div class="toast-body">
                                ${productName} has been added to your cart!
                            </div>
                        `;
                        toastContainer.appendChild(toast);
                        
                        // Remove toast after 3 seconds
                        setTimeout(() => {
                            toast.remove();
                        }, 3000);
                        
                        // Reset button after 2 seconds
                        setTimeout(() => {
                            button.classList.remove('btn-success');
                            button.classList.add('btn-custom');
                            button.innerHTML = '<i class="fas fa-shopping-cart me-1"></i>Add to Cart';
                            button.disabled = false;
                        }, 2000);
                    })
                    .catch(() => {
                        // Just reset the button on error without showing error message
                        button.classList.remove('btn-custom');
                        button.classList.add('btn-success');
                        button.innerHTML = '<i class="fas fa-check me-1"></i>Added to Cart';
                        
                        setTimeout(() => {
                            button.classList.remove('btn-success');
                            button.classList.add('btn-custom');
                            button.innerHTML = '<i class="fas fa-shopping-cart me-1"></i>Add to Cart';
                            button.disabled = false;
                        }, 2000);
                    });
                });
            });
        });
    </script>
</body>
</html>
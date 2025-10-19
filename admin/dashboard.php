<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Admin.php';

// Redirect if user is not logged in as admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../login.php');
    exit();
}

$admin = new Admin();
$stats = $admin->getDashboardStats();
$recent_users = $admin->getRecentUsers();
$products = $admin->getAllProducts();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../login.php');
    exit();
}

$page_title = 'Dashboard';
include 'includes/header.php';
?>
        <!-- Welcome Section -->
        <div class="stats-card">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-5 fw-bold mb-3">
                        Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!
                    </h1>
                    <p class="lead mb-0">Manage your sports store from the admin panel</p>
                </div>
                <div class="col-lg-4 text-center">
                    <i class="fas fa-cogs" style="font-size: 8rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-3x text-primary mb-3"></i>
                        <h3 class="stat-number"><?php echo $stats['total_users']; ?></h3>
                        <h5 class="card-title">Total Users</h5>
                        <p class="card-text">Registered customers</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-box fa-3x text-success mb-3"></i>
                        <h3 class="stat-number"><?php echo $stats['total_products']; ?></h3>
                        <h5 class="card-title">Total Products</h5>
                        <p class="card-text">Sports items in store</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-user-plus fa-3x text-warning mb-3"></i>
                        <h3 class="stat-number"><?php echo $stats['recent_users']; ?></h3>
                        <h5 class="card-title">New Users</h5>
                        <p class="card-text">Last 7 days</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card admin-card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-tags fa-3x text-info mb-3"></i>
                        <h3 class="stat-number"><?php echo $stats['categories']; ?></h3>
                        <h5 class="card-title">Categories</h5>
                        <p class="card-text">Product categories</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="card admin-card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="add_product.php" class="btn btn-admin w-100">
                                    <i class="fas fa-plus me-2"></i>Add New Product
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="products.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-box me-2"></i>Manage Products
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 mb-3">
                                <a href="users.php" class="btn btn-outline-success w-100">
                                    <i class="fas fa-users me-2"></i>View Users
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Products -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card admin-card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-box me-2"></i>Recent Products</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($products, 0, 5) as $product): ?>
                                    <tr>
                                        <td>
                                            <?php if ($product['image_url']): ?>
                                                <img src="<?php echo htmlspecialchars('../' . $product['image_url']); ?>" 
                                                     alt="Product" class="product-image">
                                            <?php else: ?>
                                                <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo htmlspecialchars($product['category']); ?></span>
                                        </td>
                                        <td>₹<?php echo number_format($product['price'], 2); ?></td>
                                        <td>
                                            <span class="badge <?php echo $product['stock_quantity'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo $product['stock_quantity']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="products.php" class="btn btn-admin">View All Products</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Recent Users</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach (array_slice($recent_users, 0, 5) as $user): ?>
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h6>
                                <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <?php if (empty($recent_users)): ?>
                        <p class="text-muted text-center">No recent users</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>

<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Admin.php';

// Redirect if user is not logged in as admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

$admin = new Admin();
$success_message = '';
$error_message = '';

// Get product ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($product_id <= 0) {
    header('Location: products.php');
    exit();
}

// Get product data
$product_data = $admin->getAllProducts();
$current_product = null;
foreach ($product_data as $product) {
    if ($product['id'] == $product_id) {
        $current_product = $product;
        break;
    }
}

if (!$current_product) {
    header('Location: products.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $stock_quantity = intval($_POST['stock_quantity']);
    
    // Handle file upload
    $image_url = $current_product['image_url']; // Keep existing image by default
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../uploads/';
        $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (!in_array($file_extension, $allowed_types)) {
            $error_message = 'Only JPG, JPEG, PNG & WEBP files are allowed.';
        } else {
            $file_name = 'product_' . time() . '_' . uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                // Delete old image if it exists and is not the default image
                if (!empty($current_product['image_url']) && file_exists(__DIR__ . '/..' . parse_url($current_product['image_url'], PHP_URL_PATH))) {
                    unlink(__DIR__ . '/..' . parse_url($current_product['image_url'], PHP_URL_PATH));
                }
                $image_url = '../uploads/' . $file_name;
            } else {
                $error_message = 'Failed to upload image. Please try again.';
            }
        }
    }

    // Validation
    if (empty($name) || empty($description) || $price <= 0 || empty($category) || $stock_quantity < 0) {
        $error_message = 'Please fill in all fields with valid values.';
    } else {
        // Check if any values have changed
        $has_changes = false;
        if ($name !== $current_product['name'] ||
            $description !== $current_product['description'] ||
            $price != $current_product['price'] ||
            $category !== $current_product['category'] ||
            $image_url !== $current_product['image_url'] ||
            $stock_quantity != $current_product['stock_quantity']) {
            $has_changes = true;
        }

        if (!$has_changes) {
            $error_message = 'No changes were made to the product.';
        } else {
            $product_data = [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category' => $category,
                'image_url' => $image_url,
                'stock_quantity' => $stock_quantity
            ];

            if ($admin->updateProduct($product_id, $product_data)) {
                $success_message = 'Product updated successfully!';
                // Refresh product data
                $product_data = $admin->getAllProducts();
                foreach ($product_data as $product) {
                    if ($product['id'] == $product_id) {
                        $current_product = $product;
                        break;
                    }
                }
            } else {
                $error_message = 'Failed to update product. Please try again.';
            }
        }
    }
}

$page_title = 'Edit Product';
include 'includes/header.php';
?>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card admin-card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Product</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($success_message): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($error_message): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Product Preview -->
                        <div class="row mb-4">
                            <div class="col-lg-12">
                                <h6>Product Preview:</h6>
                                <div class="d-flex align-items-center">
                                    <?php if ($current_product['image_url']): ?>
                                        <img src="<?php echo htmlspecialchars(str_replace('../', '/', $current_product['image_url'])); ?>" 
                                             alt="Product" class="product-preview me-3" style="width: 100px; height: 100px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="product-preview bg-light d-flex align-items-center justify-content-center me-3" 
                                             style="width: 100px; height: 100px;">
                                            <i class="fas fa-image fa-2x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <h5><?php echo htmlspecialchars($current_product['name']); ?></h5>
                                        <p class="text-muted mb-0">₹<?php echo number_format($current_product['price'], 2); ?></p>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($current_product['category']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Product Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo htmlspecialchars($current_product['name']); ?>" 
                                           required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-control" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Football" <?php echo ($current_product['category'] == 'Football') ? 'selected' : ''; ?>>Football</option>
                                        <option value="Basketball" <?php echo ($current_product['category'] == 'Basketball') ? 'selected' : ''; ?>>Basketball</option>
                                        <option value="Tennis" <?php echo ($current_product['category'] == 'Tennis') ? 'selected' : ''; ?>>Tennis</option>
                                        <option value="Fitness" <?php echo ($current_product['category'] == 'Fitness') ? 'selected' : ''; ?>>Fitness</option>
                                        <option value="Running" <?php echo ($current_product['category'] == 'Running') ? 'selected' : ''; ?>>Running</option>
                                        <option value="Swimming" <?php echo ($current_product['category'] == 'Swimming') ? 'selected' : ''; ?>>Swimming</option>
                                        <option value="Golf" <?php echo ($current_product['category'] == 'Golf') ? 'selected' : ''; ?>>Golf</option>
                                        <option value="Volleyball" <?php echo ($current_product['category'] == 'Volleyball') ? 'selected' : ''; ?>>Volleyball</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($current_product['description']); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price (₹) *</label>
                                    <input type="number" class="form-control" id="price" name="price" 
                                           value="<?php echo $current_product['price']; ?>" 
                                           step="0.01" min="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="stock_quantity" class="form-label">Stock Quantity *</label>
                                    <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                                           value="<?php echo $current_product['stock_quantity']; ?>" 
                                           min="0" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="product_image" class="form-label">Product Image</label>
                                <div class="row align-items-center">
                                    <div class="col-md-4 mb-3">
                                        <div class="current-image-preview">
                                            <?php if ($current_product['image_url']): ?>
                                                <img src="<?php echo htmlspecialchars(str_replace('../', '/', $current_product['image_url'])); ?>" 
                                                     alt="Current product image" class="img-fluid rounded mb-2" 
                                                     style="max-height: 150px; width: auto;">
                                                <p class="text-muted small">Current image</p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="file" class="form-control" id="product_image" name="product_image" 
                                               accept=".jpg,.jpeg,.png,.webp">
                                        <small class="text-muted d-block mt-2">
                                            Upload a new image (JPG, JPEG, PNG, or WEBP). Leave empty to keep the current image.
                                            <br>Recommended size: 1200x1200 pixels or larger for best quality
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-admin">
                                    <i class="fas fa-save me-2"></i>Update Product
                                </button>
                                <a href="products.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Products
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>

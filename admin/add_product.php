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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']);
    $stock_quantity = intval($_POST['stock_quantity']);
    $image_url = '';

    // Handle file upload
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/../uploads/';
        $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (!in_array($file_extension, $allowed_extensions)) {
            $error_message = 'Invalid file type. Please upload a JPG, PNG, or WebP image.';
        } else {
            $unique_filename = 'product_' . uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $file_extension;
            $upload_path = $upload_dir . $unique_filename;
            
            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $upload_path)) {
                $image_url = 'uploads/' . $unique_filename;
            } else {
                $error_message = 'Failed to upload image. Please try again.';
            }
        }
    }

    // Validation
    if (empty($name) || empty($description) || $price <= 0 || empty($category) || $stock_quantity < 0) {
        $error_message = 'Please fill in all fields with valid values.';
    } else {
        $product_data = [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'category' => $category,
            'image_url' => $image_url,
            'stock_quantity' => $stock_quantity
        ];

        if ($admin->createProduct($product_data)) {
            $success_message = 'Product added successfully!';
            // Clear form data
            $_POST = array();
        } else {
            $error_message = 'Failed to add product. Please try again.';
        }
    }
}

$page_title = 'Add Product';
include 'includes/header.php';
?>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card admin-card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Product</h4>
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

                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Product Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                                           required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="category" class="form-label">Category *</label>
                                    <select class="form-control" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Football" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Football') ? 'selected' : ''; ?>>Football</option>
                                        <option value="Basketball" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Basketball') ? 'selected' : ''; ?>>Basketball</option>
                                        <option value="Tennis" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Tennis') ? 'selected' : ''; ?>>Tennis</option>
                                        <option value="Fitness" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Fitness') ? 'selected' : ''; ?>>Fitness</option>
                                        <option value="Running" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Running') ? 'selected' : ''; ?>>Running</option>
                                        <option value="Swimming" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Swimming') ? 'selected' : ''; ?>>Swimming</option>
                                        <option value="Golf" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Golf') ? 'selected' : ''; ?>>Golf</option>
                                        <option value="Volleyball" <?php echo (isset($_POST['category']) && $_POST['category'] == 'Volleyball') ? 'selected' : ''; ?>>Volleyball</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description *</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price ($) *</label>
                                    <input type="number" class="form-control" id="price" name="price" 
                                           value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" 
                                           step="0.01" min="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="stock_quantity" class="form-label">Stock Quantity *</label>
                                    <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                                           value="<?php echo isset($_POST['stock_quantity']) ? htmlspecialchars($_POST['stock_quantity']) : ''; ?>" 
                                           min="0" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="product_image" class="form-label">Product Image</label>
                                <input type="file" class="form-control" id="product_image" name="product_image" 
                                       accept="image/*">
                                <div class="mt-2" id="image_preview"></div>
                                <small class="text-muted">Upload a high-quality image (JPG, PNG, or WebP format)<br>
                                Recommended size: 1200x1200 pixels or larger for best quality</small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-admin">
                                    <i class="fas fa-save me-2"></i>Add Product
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

<script>
document.getElementById('product_image').addEventListener('change', function(e) {
    const preview = document.getElementById('image_preview');
    preview.innerHTML = '';
    
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.classList.add('img-fluid');
            preview.appendChild(img);
        }
        reader.readAsDataURL(this.files[0]);
    }
});
</script>

<?php include 'includes/footer.php'; ?>

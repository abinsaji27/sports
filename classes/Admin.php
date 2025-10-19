



<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Product.php';

/**
 * Admin Class for handling admin operations
 */
class Admin {
    private $conn;
    private $user;
    private $product;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->user = new User();
        $this->product = new Product();
    }

    /**
     * Check if user is admin
     * @param int $user_id
     * @return bool
     */
    public function isAdmin($user_id) {
        // For simplicity, we'll check if user_id is 1 (first registered user is admin)
        // In a real application, you'd have an admin role field in users table
        return $user_id == 1;
    }

    /**
     * Get all users
     * @return array
     */
    public function getAllUsers() {
        $query = "SELECT id, username, email, first_name, last_name, phone, address, is_active, created_at, updated_at FROM users ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get user count
     * @return int
     */
    public function getUserCount() {
        $query = "SELECT COUNT(*) as count FROM users";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'];
    }

    /**
     * Get product count
     * @return int
     */
    public function getProductCount() {
        return $this->product->getProductCount();
    }

    /**
     * Get recent users (last 7 days)
     * @return array
     */
    public function getRecentUsers() {
        $query = "SELECT id, username, email, first_name, last_name, created_at 
                  FROM users 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get dashboard statistics
     * @return array
     */
    public function getDashboardStats() {
        return [
            'total_users' => $this->getUserCount(),
            'total_products' => $this->getProductCount(),
            'recent_users' => count($this->getRecentUsers()),
            'categories' => count($this->product->getCategories())
        ];
    }

    /**
     * Delete user
     * @param int $user_id
     * @return bool
     */
    /**
     * Toggle user active status
     * @param int $user_id
     * @param bool $active
     * @return bool
     */
    public function toggleUserStatus($user_id, $active) {
        // Don't allow modifying admin user
        if ($user_id == 1) {
            return false;
        }

        $query = "UPDATE users SET is_active = :is_active WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':is_active', $active ? 1 : 0, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteUser($user_id) {
        // Don't allow deleting admin user
        if ($user_id == 1) {
            return false;
        }

        $query = "DELETE FROM users WHERE id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }

    /**
     * Get all products for admin
     * @return array
     */
    public function getAllProducts() {
        return $this->product->getAllProducts();
    }

    /**
     * Create new product
     * @param array $product_data
     * @return bool
     */
    public function createProduct($product_data) {
        $this->product->name = $product_data['name'];
        $this->product->description = $product_data['description'];
        $this->product->price = $product_data['price'];
        $this->product->category = $product_data['category'];
        $this->product->image_url = $product_data['image_url'];
        $this->product->stock_quantity = $product_data['stock_quantity'];

        return $this->product->create();
    }

    /**
     * Update product
     * @param int $product_id
     * @param array $product_data
     * @return bool
     */
    public function updateProduct($product_id, $product_data) {
        $this->product->name = $product_data['name'];
        $this->product->description = $product_data['description'];
        $this->product->price = $product_data['price'];
        $this->product->category = $product_data['category'];
        $this->product->image_url = $product_data['image_url'];
        $this->product->stock_quantity = $product_data['stock_quantity'];

        return $this->product->update($product_id);
    }

    /**
     * Delete product
     * @param int $product_id
     * @return bool
     */
    public function deleteProduct($product_id) {
        return $this->product->delete($product_id);
    }
}
?>

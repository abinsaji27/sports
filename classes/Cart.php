<?php
require_once __DIR__ . '/../config/database.php';

class Cart {
    private $conn;
    private $table_name = "cart";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Add item to cart
     * @param int $user_id
     * @param int $product_id
     * @param int $quantity
     * @return bool
     */
    public function addToCart($user_id, $product_id, $quantity = 1) {
        // Check if item already exists in cart
        $existing = $this->getCartItem($user_id, $product_id);
        
        if ($existing) {
            // Update quantity
            $query = "UPDATE " . $this->table_name . "
                     SET quantity = quantity + :quantity
                     WHERE user_id = :user_id AND product_id = :product_id";
        } else {
            // Add new item
            $query = "INSERT INTO " . $this->table_name . "
                     (user_id, product_id, quantity)
                     VALUES (:user_id, :product_id, :quantity)";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':quantity', $quantity);

        return $stmt->execute();
    }

    /**
     * Get all cart items for a user with product details
     * @param int $user_id
     * @return array
     */
    public function getCartItems($user_id) {
        $query = "SELECT c.*, p.name, p.price, p.image_url, p.stock_quantity
                 FROM " . $this->table_name . " c
                 LEFT JOIN products p ON c.product_id = p.id
                 WHERE c.user_id = :user_id AND p.id IS NOT NULL";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get cart item
     * @param int $user_id
     * @param int $product_id
     * @return array|false
     */
    public function getCartItem($user_id, $product_id) {
        $query = "SELECT * FROM " . $this->table_name . "
                 WHERE user_id = :user_id AND product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);
        $stmt->execute();

        return $stmt->fetch();
    }

    /**
     * Get user's cart items with product details
     * @param int $user_id
     * @return array
     */
    public function getUserCart($user_id) {
        $query = "SELECT c.*, p.name, p.price, p.image_url, p.stock_quantity
                 FROM " . $this->table_name . " c
                 JOIN products p ON c.product_id = p.id
                 WHERE c.user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Update cart item quantity
     * @param int $user_id
     * @param int $product_id
     * @param int $quantity
     * @return bool
     */
    public function updateQuantity($user_id, $product_id, $quantity) {
        $query = "UPDATE " . $this->table_name . "
                 SET quantity = :quantity
                 WHERE user_id = :user_id AND product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':quantity', $quantity);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);

        return $stmt->execute();
    }

    /**
     * Remove item from cart
     * @param int $user_id
     * @param int $product_id
     * @return bool
     */
    public function removeFromCart($user_id, $product_id) {
        $query = "DELETE FROM " . $this->table_name . "
                 WHERE user_id = :user_id AND product_id = :product_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':product_id', $product_id);

        return $stmt->execute();
    }

    /**
     * Clear user's cart
     * @param int $user_id
     * @return bool
     */
    public function clearCart($user_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }

    /**
     * Get cart total
     * @param int $user_id
     * @return float
     */
    public function getCartTotal($user_id) {
        $query = "SELECT SUM(c.quantity * p.price) as total
                 FROM " . $this->table_name . " c
                 JOIN products p ON c.product_id = p.id
                 WHERE c.user_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}
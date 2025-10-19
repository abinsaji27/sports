<?php
require_once __DIR__ . '/../config/database.php';

class Order {
    private $conn;
    private $table_name = "orders";

    public $id;
    public $user_id;
    public $total_amount;
    public $status;
    public $shipping_address;
    public $created_at;
    public $updated_at;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Get all orders for a user
     * @param int $user_id
     * @return array
     */
    public function getUserOrders($user_id) {
        // First get all orders
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE user_id = :user_id 
                 ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();

        $orders = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // For each order, get its items
            $itemsQuery = "SELECT oi.id, oi.quantity, oi.price, p.name 
                          FROM order_items oi 
                          JOIN products p ON oi.product_id = p.id 
                          WHERE oi.order_id = :order_id";
            
            $itemsStmt = $this->conn->prepare($itemsQuery);
            $itemsStmt->bindParam(':order_id', $row['id']);
            $itemsStmt->execute();
            
            $row['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
            $orders[] = $row;
        }

        return $orders;
    }

    /**
     * Create a new order
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, total_amount, status, shipping_address) 
                  VALUES (:user_id, :total_amount, :status, :shipping_address)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':total_amount', $this->total_amount);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':shipping_address', $this->shipping_address);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    /**
     * Add items to an order
     * @param int $order_id
     * @param array $items Array of items with product_id, quantity, and price
     * @return bool
     */
    public function addOrderItems($order_id, $items) {
        $query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                  VALUES (:order_id, :product_id, :quantity, :price)";

        $stmt = $this->conn->prepare($query);

        foreach ($items as $item) {
            $stmt->bindParam(':order_id', $order_id);
            $stmt->bindParam(':product_id', $item['product_id']);
            $stmt->bindParam(':quantity', $item['quantity']);
            $stmt->bindParam(':price', $item['price']);

            if (!$stmt->execute()) {
                return false;
            }
        }
        return true;
    }

    /**
     * Update order status
     * @param int $order_id
     * @param string $status
     * @return bool
     */
    public function updateStatus($order_id, $status) {
        $query = "UPDATE " . $this->table_name . "
                  SET status = :status 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $order_id);

        return $stmt->execute();
    }

    /**
     * Get single order by ID
     * @param int $order_id
     * @param int $user_id Optional user ID to verify ownership
     * @return array|false
     */
    public function getOrderById($order_id, $user_id = null) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE id = :order_id";

        if ($user_id) {
            $query .= " AND user_id = :user_id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $order_id);
        if ($user_id) {
            $stmt->bindParam(':user_id', $user_id);
        }
        
        $stmt->execute();
        
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Get order items
            $itemsQuery = "SELECT oi.id, oi.quantity, oi.price, p.name 
                          FROM order_items oi 
                          JOIN products p ON oi.product_id = p.id 
                          WHERE oi.order_id = :order_id";
            
            $itemsStmt = $this->conn->prepare($itemsQuery);
            $itemsStmt->bindParam(':order_id', $order_id);
            $itemsStmt->execute();
            
            $row['items'] = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
            return $row;
        }
        
        return false;
    }
}
<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Product Class for handling product operations
 */
class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $name;
    public $description;
    public $price;
    public $category;
    public $image_url;
    public $stock_quantity;
    public $created_at;
    public $updated_at;

    /**
     * Constructor
     */
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Create new product
     * @return bool
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (name, description, price, category, image_url, stock_quantity) 
                  VALUES (:name, :description, :price, :category, :image_url, :stock_quantity)";

        $stmt = $this->conn->prepare($query);

        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':stock_quantity', $this->stock_quantity);

        return $stmt->execute();
    }

    /**
     * Get all products
     * @return array
     */
    public function getAllProducts() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get product by ID
     * @param int $id
     * @return array|false
     */
    public function getProductById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return false;
    }

    /**
     * Update product
     * @param int $id
     * @return bool
     */
    public function update($id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET name = :name, description = :description, price = :price, 
                      category = :category, image_url = :image_url, stock_quantity = :stock_quantity 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':image_url', $this->image_url);
        $stmt->bindParam(':stock_quantity', $this->stock_quantity);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Delete product
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Get products by category
     * @param string $category
     * @return array
     */
    public function getProductsByCategory($category) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE category = :category ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category', $category);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Search products
     * @param string $search_term
     * @return array
     */
    public function searchProducts($search_term) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE name LIKE :search OR description LIKE :search OR category LIKE :search 
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $search_param = "%{$search_term}%";
        $stmt->bindParam(':search', $search_param);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Get product count
     * @return int
     */
    public function getProductCount() {
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'];
    }

    /**
     * Get categories
     * @return array
     */
    public function getCategories() {
        $query = "SELECT DISTINCT category FROM " . $this->table_name . " ORDER BY category";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return array_column($stmt->fetchAll(), 'category');
    }

    /**
     * Sort products
     * @param string $sort_by
     * @param string $order
     * @return array
     */
    public function sortProducts($sort_by, $order = 'ASC') {
        $allowed_fields = ['price', 'created_at', 'name'];
        $sort_by = in_array($sort_by, $allowed_fields) ? $sort_by : 'created_at';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY {$sort_by} {$order}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>

<?php
/**
 * Fixed Database Class - MariaDB Compatible
 */
class Database {
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $dbname = 'ecommerce';
    public $conn;

    public function __construct() {
        try {
            $this->conn = new PDO("mysql:host=$this->host;dbname=$this->dbname;charset=utf8mb4", $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            // Graceful error handling
            error_log("Database Error: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }

    // Fixed query method
    public function query($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            
            // Bind parameters with proper types
            foreach ($params as $key => $value) {
                if (is_int($value)) {
                    $stmt->bindValue($key + 1, $value, PDO::PARAM_INT);
                } else {
                    $stmt->bindValue($key + 1, $value, PDO::PARAM_STR);
                }
            }
            
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " - SQL: " . $sql);
            return false;
        }
    }

    public function fetch($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
    }

    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : false;
    }

    // FIXED: MariaDB compatible LIMIT syntax
    public function getFeaturedProducts($limit = 8) {
        $sql = "SELECT * FROM products WHERE is_featured = 1 AND is_active = 1 LIMIT ?";
        return $this->fetchAll($sql, [$limit]);
    }

    public function getActiveAds() {
        return $this->fetchAll("SELECT * FROM ads WHERE is_active = 1");
    }

    public function getMainCategories() {
        return $this->fetchAll("SELECT * FROM categories WHERE parent_id IS NULL AND is_active = 1");
    }

    public function getProductRating($productId) {
        return $this->fetch(
            "SELECT AVG(rating) as avg_rating, COUNT(*) as review_count FROM reviews WHERE product_id = ? AND is_approved = 1", 
            [$productId]
        );
    }

    // Create tables if they don't exist
    public function createTables() {
        $tables = [
            "CREATE TABLE IF NOT EXISTS products (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(255) NOT NULL,
                description TEXT,
                price DECIMAL(10,2) NOT NULL,
                compare_price DECIMAL(10,2),
                featured_image VARCHAR(255),
                is_featured BOOLEAN DEFAULT FALSE,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS categories (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(100) NOT NULL,
                parent_id INT NULL,
                image VARCHAR(255),
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS ads (
                id INT PRIMARY KEY AUTO_INCREMENT,
                title VARCHAR(255) NOT NULL,
                image VARCHAR(255) NOT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            
            "CREATE TABLE IF NOT EXISTS reviews (
                id INT PRIMARY KEY AUTO_INCREMENT,
                product_id INT NOT NULL,
                rating INT,
                is_approved BOOLEAN DEFAULT FALSE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )"
        ];

        foreach ($tables as $sql) {
            $this->query($sql);
        }
        
        // Insert sample data for demo
        $this->insertSampleData();
    }

    private function insertSampleData() {
        // Insert sample categories
        $this->query("INSERT IGNORE INTO categories (name) VALUES 
            ('Electronics'), ('Clothing'), ('Home & Garden'), ('Sports')");
        
        // Insert sample products
        $sampleProducts = [
            ['Wireless Headphones', 'High-quality wireless headphones with noise cancellation', 199.99, 249.99, 1],
            ['Smart Watch', 'Feature-rich smartwatch with health monitoring', 299.99, 349.99, 1],
            ['Running Shoes', 'Comfortable running shoes for all terrains', 89.99, 119.99, 2],
            ['Coffee Maker', 'Automatic coffee maker with timer', 79.99, null, 3],
            ['Yoga Mat', 'Non-slip yoga mat for exercise', 29.99, 39.99, 4]
        ];

        foreach ($sampleProducts as $product) {
            $this->query(
                "INSERT IGNORE INTO products (name, description, price, compare_price, category_id, is_featured, featured_image) 
                 VALUES (?, ?, ?, ?, ?, 1, 'default.jpg')",
                $product
            );
        }

        // Insert sample ads
        $this->query("INSERT IGNORE INTO ads (title, image, is_active) VALUES 
            ('Summer Sale', 'summer-banner.jpg', 1),
            ('New Arrivals', 'new-arrivals.jpg', 1)");
    }
}

// Initialize database and create tables
try {
    $db = new Database();
    // Uncomment the next line to create tables on first run
    // $db->createTables();
} catch (Exception $e) {
    error_log("Database initialization failed: " . $e->getMessage());
}
?>
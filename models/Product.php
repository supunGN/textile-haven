<?php
require_once __DIR__ . '/../includes/db.php';

class Product
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all products
     */
    public function getAllProducts($limit = null)
    {
        try {
            $sql = "SELECT * FROM products ORDER BY created_at DESC";
            if ($limit) {
                $sql .= " LIMIT " . (int)$limit;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get product by ID
     */
    public function getProductById($id)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts($limit = 6)
    {
        try {
            // Use direct query instead of prepared statement for LIMIT
            $sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT " . (int)$limit;
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Search products
     */
    public function searchProducts($query)
    {
        try {
            $searchTerm = '%' . $query . '%';
            $stmt = $this->pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY created_at DESC");
            $stmt->execute([$searchTerm, $searchTerm]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Add new product (Admin only)
     */
    public function addProduct($name, $description, $price, $stock, $image = null)
    {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO products (name, description, price, stock, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $description, $price, $stock, $image]);

            return ['success' => true, 'message' => 'Product added successfully!', 'id' => $this->pdo->lastInsertId()];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to add product.'];
        }
    }

    /**
     * Update product (Admin only)
     */
    public function updateProduct($id, $name, $description, $price, $stock, $image = null)
    {
        try {
            if ($image) {
                $stmt = $this->pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ?");
                $stmt->execute([$name, $description, $price, $stock, $image, $id]);
            } else {
                $stmt = $this->pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ? WHERE id = ?");
                $stmt->execute([$name, $description, $price, $stock, $id]);
            }

            return ['success' => true, 'message' => 'Product updated successfully!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update product.'];
        }
    }

    /**
     * Delete product (Admin only)
     */
    public function deleteProduct($id)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);

            return ['success' => true, 'message' => 'Product deleted successfully!'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete product.'];
        }
    }

    /**
     * Update product stock
     */
    public function updateStock($id, $quantity)
    {
        try {
            $stmt = $this->pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
            $stmt->execute([$quantity, $id, $quantity]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Check if product is in stock
     */
    public function isInStock($id, $quantity = 1)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT stock FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();

            return $product && $product['stock'] >= $quantity;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Get products with pagination
     */
    public function getProductsWithPagination($page = 1, $perPage = 12)
    {
        try {
            $offset = ($page - 1) * $perPage;

            // Get total count
            $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM products");
            $countStmt->execute();
            $total = $countStmt->fetchColumn();

            // Get products for current page - use direct query for LIMIT and OFFSET
            $sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
            $stmt = $this->pdo->query($sql);
            $products = $stmt->fetchAll();

            return [
                'products' => $products,
                'total' => $total,
                'pages' => ceil($total / $perPage),
                'current_page' => $page
            ];
        } catch (PDOException $e) {
            return [
                'products' => [],
                'total' => 0,
                'pages' => 0,
                'current_page' => $page
            ];
        }
    }

    /**
     * Get product categories (for future use)
     */
    public function getCategories()
    {
        return [
            'dresses' => 'Dresses',
            'tops' => 'Tops',
            'skirts' => 'Skirts',
            'pants' => 'Pants',
            'outerwear' => 'Outerwear',
            'accessories' => 'Accessories'
        ];
    }

    /**
     * Format price for display
     */
    public function formatPrice($price)
    {
        return '$' . number_format($price, 2);
    }
}

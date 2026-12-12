<?php 
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class ProductModel 
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết truy vấn danh sách sản phẩm 
    public function getAllProduct(?string $keyword = null, ?int $categoryId = null): array
    {
        $sql = "SELECT p.id, p.name, p.image_path, p.price, p.stock,
                       COALESCE(c.name, 'Chưa phân loại') AS category_name
                FROM products p
                LEFT JOIN categories c
                    ON c.id = p.category_id AND c.status = 'active'
                WHERE p.status = 'active'";
        $params = [];

        if ($categoryId !== null) {
            $sql .= ' AND p.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        if ($keyword !== null && trim($keyword) !== '') {
            $words = preg_split('/\s+/u', trim($keyword), -1, PREG_SPLIT_NO_EMPTY);
            $conditions = [];

            foreach ($words as $index => $word) {
                $nameParam = 'name_keyword_' . $index;
                $categoryParam = 'category_keyword_' . $index;
                $conditions[] = "(p.name LIKE :{$nameParam} OR c.name LIKE :{$categoryParam})";
                $escapedWord = '%' . str_replace(['%', '_'], ['\%', '\_'], $word) . '%';
                $params[$nameParam] = $escapedWord;
                $params[$categoryParam] = $escapedWord;
            }

            if ($conditions !== []) {
                $sql .= ' AND (' . implode(' OR ', $conditions) . ')';
            }
        }

        $sql .= ' ORDER BY p.created_at DESC, p.id DESC';

        if ($params !== []) {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        return $this->conn->query($sql)->fetchAll();
    }

    public function getProductsForAdmin(): array
    {
        $sql = "SELECT p.id, p.name, p.image_path, p.price, p.stock, p.status, p.category_id,
                       c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                ORDER BY p.created_at DESC, p.id DESC";

        return $this->conn->query($sql)->fetchAll();
    }

    public function getProductCategories(): array
    {
        return $this->conn
            ->query("SELECT id, name FROM categories WHERE status = 'active' ORDER BY name")
            ->fetchAll();
    }

    public function findProductById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT id, name, image_path, price, stock, status, category_id
             FROM products
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product ?: null;
    }

    public function findActiveProductById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, name, price, stock, status
             FROM products
             WHERE id = :id AND status = 'active'
             LIMIT 1"
        );
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product ?: null;
    }

    public function createProduct(
        string $name,
        float $price,
        int $stock,
        ?int $categoryId,
        string $status,
        ?string $imagePath
    ): void {
        $stmt = $this->conn->prepare(
            'INSERT INTO products (name, image_path, price, stock, category_id, status)
             VALUES (:name, :image_path, :price, :stock, :category_id, :status)'
        );
        $stmt->execute([
            'name' => $name,
            'image_path' => $imagePath,
            'price' => $price,
            'stock' => $stock,
            'category_id' => $categoryId,
            'status' => $status,
        ]);
    }

    public function updateProduct(
        int $id,
        string $name,
        float $price,
        int $stock,
        ?int $categoryId,
        string $status,
        ?string $imagePath
    ): void {
        $stmt = $this->conn->prepare(
            'UPDATE products
             SET name = :name, image_path = COALESCE(:image_path, image_path),
                 price = :price, stock = :stock,
                 category_id = :category_id, status = :status
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'name' => $name,
            'image_path' => $imagePath,
            'price' => $price,
            'stock' => $stock,
            'category_id' => $categoryId,
            'status' => $status,
        ]);
    }

    public function deleteProduct(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function getAllCategories(): array
    {
        $sql = "SELECT c.id, c.name
                FROM categories c
                WHERE c.status = 'active'
                ORDER BY CASE c.name
                    WHEN 'Quần' THEN 0
                    WHEN 'Áo' THEN 1
                    WHEN 'Giày dép' THEN 2
                    ELSE 3
                END, c.name";

        return $this->conn->query($sql)->fetchAll();
    }

    public function getCategoriesForAdmin(): array
    {
        $sql = "SELECT c.id, c.name, c.image_path, c.status, COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id, c.name, c.image_path, c.status
                ORDER BY c.name";

        return $this->conn->query($sql)->fetchAll();
    }

    public function findCategoryById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT id, name, image_path, status FROM categories WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch();

        return $category ?: null;
    }

    public function categoryNameExists(string $name, ?int $exceptId = null): bool
    {
        $sql = 'SELECT 1 FROM categories WHERE name = :name';
        $params = ['name' => $name];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $exceptId;
        }

        $stmt = $this->conn->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        return $stmt->fetchColumn() !== false;
    }

    public function createCategory(string $name, string $status, ?string $imagePath): void
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO categories (name, image_path, status) VALUES (:name, :image_path, :status)'
        );
        $stmt->execute(['name' => $name, 'image_path' => $imagePath, 'status' => $status]);
    }

    public function updateCategory(int $id, string $name, string $status, ?string $imagePath): void
    {
        $stmt = $this->conn->prepare(
            'UPDATE categories
             SET name = :name, image_path = COALESCE(:image_path, image_path), status = :status
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'name' => $name,
            'image_path' => $imagePath,
            'status' => $status,
        ]);
    }

    public function deleteCategory(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

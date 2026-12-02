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
    public function getAllProduct()
    {
        
    }

    public function getAllCategories(): array
    {
        $sql = "SELECT c.id, c.name, COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p
                    ON p.category_id = c.id AND p.status = 'active'
                WHERE c.status = 'active'
                GROUP BY c.id, c.name
                ORDER BY c.name";

        return $this->conn->query($sql)->fetchAll();
    }

    public function getCategoriesForAdmin(): array
    {
        $sql = "SELECT c.id, c.name, c.status, COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id, c.name, c.status
                ORDER BY c.name";

        return $this->conn->query($sql)->fetchAll();
    }

    public function findCategoryById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT id, name, status FROM categories WHERE id = :id LIMIT 1'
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

    public function createCategory(string $name, string $status): void
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO categories (name, status) VALUES (:name, :status)'
        );
        $stmt->execute(['name' => $name, 'status' => $status]);
    }

    public function updateCategory(int $id, string $name, string $status): void
    {
        $stmt = $this->conn->prepare(
            'UPDATE categories SET name = :name, status = :status WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'name' => $name, 'status' => $status]);
    }

    public function deleteCategory(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}

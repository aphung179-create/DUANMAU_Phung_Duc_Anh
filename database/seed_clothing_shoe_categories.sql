INSERT INTO categories (name, status)
VALUES ('Quần áo', 'active'), ('Giày dép', 'active')
ON DUPLICATE KEY UPDATE status = 'active';

UPDATE products AS p
JOIN categories AS c ON c.name = 'Quần áo'
SET p.category_id = c.id
WHERE p.id = 1 AND p.name = 'Sản phẩm mẫu A';

UPDATE products AS p
JOIN categories AS c ON c.name = 'Giày dép'
SET p.category_id = c.id
WHERE p.id = 2 AND p.name = 'Sản phẩm mẫu B';

UPDATE products AS p
JOIN categories AS c ON c.name = 'Giày dép'
SET p.category_id = c.id
WHERE p.id = 3 AND p.name = 'Sản phẩm mẫu C';

INSERT INTO categories (name, status)
VALUES ('Quần', 'active'), ('Áo', 'active'), ('Giày dép', 'active')
ON DUPLICATE KEY UPDATE status = 'active';

UPDATE products AS p
JOIN categories AS c ON c.name = 'Áo'
SET p.category_id = c.id
WHERE p.id = 1 AND p.name IN ('Sản phẩm mẫu A', 'Áo thun Dior');

UPDATE products AS p
JOIN categories AS c ON c.name = 'Giày dép'
SET p.category_id = c.id
WHERE p.id = 2 AND p.name IN ('Sản phẩm mẫu B', 'Giày sneaker Dior');

UPDATE products AS p
JOIN categories AS c ON c.name = 'Giày dép'
SET p.category_id = c.id
WHERE p.id = 3 AND p.name IN ('Sản phẩm mẫu C', 'Dép sandal Dior');

UPDATE products AS p
JOIN categories AS old_category ON old_category.id = p.category_id
JOIN categories AS shirt_category ON shirt_category.name = 'Áo'
SET p.category_id = shirt_category.id
WHERE old_category.name = 'Quần áo';

DELETE FROM categories WHERE name = 'Quần áo';

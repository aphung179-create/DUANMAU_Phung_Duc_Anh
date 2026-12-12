<?php

class OrderModel
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function createOrder(int $userId, array $cart): int
    {
        if ($cart === []) {
            throw new RuntimeException('Giỏ hàng đang trống.');
        }

        $this->conn->beginTransaction();

        try {
            $findUser = $this->conn->prepare('SELECT full_name FROM users WHERE id = :id LIMIT 1');
            $findUser->execute(['id' => $userId]);
            $user = $findUser->fetch();
            if (!$user) {
                throw new RuntimeException('Không tìm thấy tài khoản đặt hàng.');
            }

            $findProduct = $this->conn->prepare(
                'SELECT id, name, price, stock, status
                 FROM products
                 WHERE id = :id
                 LIMIT 1
                 FOR UPDATE'
            );
            $products = [];
            $total = 0.0;

            foreach ($cart as $rawProductId => $rawQuantity) {
                $productId = filter_var((string) $rawProductId, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1],
                ]);
                $quantity = filter_var($rawQuantity, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1],
                ]);

                if ($productId === false || $quantity === false) {
                    throw new RuntimeException('Thông tin giỏ hàng không hợp lệ.');
                }

                $findProduct->execute(['id' => $productId]);
                $product = $findProduct->fetch();

                if (!$product || $product['status'] !== 'active') {
                    throw new RuntimeException('Một sản phẩm trong giỏ không còn được bán.');
                }

                if ((int) $product['stock'] < $quantity) {
                    throw new RuntimeException('Tồn kho của "' . $product['name'] . '" không đủ số lượng đặt.');
                }

                $lineTotal = round((float) $product['price'] * $quantity, 2);
                $total += $lineTotal;
                $products[] = [
                    'id' => (int) $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            $createOrder = $this->conn->prepare(
                "INSERT INTO orders (user_id, customer_name, phone, address, total_amount, status)
                 VALUES (:user_id, :customer_name, '', '', :total_amount, 'pending')"
            );
            $createOrder->execute([
                'user_id' => $userId,
                'customer_name' => $user['full_name'],
                'total_amount' => round($total, 2),
            ]);
            $orderId = (int) $this->conn->lastInsertId();

            $createItem = $this->conn->prepare(
                'INSERT INTO order_items
                    (order_id, product_id, product_name, unit_price, quantity, subtotal)
                 VALUES
                    (:order_id, :product_id, :product_name, :unit_price, :quantity, :line_total)'
            );
            $decreaseStock = $this->conn->prepare(
                'UPDATE products SET stock = stock - :quantity
                 WHERE id = :id AND stock >= :minimum_stock'
            );

            foreach ($products as $product) {
                $createItem->execute([
                    'order_id' => $orderId,
                    'product_id' => $product['id'],
                    'product_name' => $product['name'],
                    'unit_price' => $product['price'],
                    'quantity' => $product['quantity'],
                    'line_total' => $product['line_total'],
                ]);
                $decreaseStock->execute([
                    'quantity' => $product['quantity'],
                    'id' => $product['id'],
                    'minimum_stock' => $product['quantity'],
                ]);

                if ($decreaseStock->rowCount() !== 1) {
                    throw new RuntimeException('Tồn kho đã thay đổi. Vui lòng kiểm tra lại giỏ hàng.');
                }
            }

            $this->conn->commit();
            return $orderId;
        } catch (Throwable $exception) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            throw $exception;
        }
    }

    public function getOrdersForAdmin(): array
    {
        $sql = 'SELECT o.id AS order_id, o.total_amount, o.status, o.created_at,
                       o.customer_name AS full_name, u.email,
                       oi.product_name, oi.unit_price, oi.quantity, oi.subtotal AS line_total
                FROM orders o
                INNER JOIN users u ON u.id = o.user_id
                INNER JOIN order_items oi ON oi.order_id = o.id
                ORDER BY o.created_at DESC, o.id DESC, oi.id';
        $rows = $this->conn->query($sql)->fetchAll();
        $orders = [];

        foreach ($rows as $row) {
            $orderId = (int) $row['order_id'];
            if (!isset($orders[$orderId])) {
                $orders[$orderId] = [
                    'id' => $orderId,
                    'total_amount' => $row['total_amount'],
                    'status' => $row['status'],
                    'created_at' => $row['created_at'],
                    'full_name' => $row['full_name'],
                    'email' => $row['email'],
                    'items' => [],
                ];
            }

            $orders[$orderId]['items'][] = [
                'product_name' => $row['product_name'],
                'unit_price' => $row['unit_price'],
                'quantity' => (int) $row['quantity'],
                'line_total' => $row['line_total'],
            ];
        }

        return array_values($orders);
    }
}

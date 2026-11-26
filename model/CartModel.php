<?php

class CartModel extends Model
{
    public function findByUser(int $userId): array
    {
        $sql = "SELECT c.*,
                       p.name AS product_name,
                       p.price AS product_price,
                       p.stock AS product_stock,
                       p.image_path AS product_image,
                       b.name AS brand_name
                FROM cart c
                INNER JOIN product p ON p.id_product = c.fk_id_product
                INNER JOIN brand b ON b.id_brand = p.fk_id_brand
                WHERE c.fk_id_user = :uid
                ORDER BY c.add_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':uid' => $userId]);
        $rows = $stmt->fetchAll();

        return array_map(fn(array $row) => CartDTO::fromDatabase($row), $rows);
    }

    public function addOrIncrement(int $userId, int $productId, int $qtd = 1): bool
    {
        $stockStmt = $this->db->prepare("SELECT stock FROM product WHERE id_product = :pid LIMIT 1");
        $stockStmt->execute([':pid' => $productId]);
        $row = $stockStmt->fetch();

        if (!$row || (int)$row['stock'] <= 0) {
            return false;
        }

        $maxStock = (int)$row['stock'];
        $addQtd   = min(max(1, $qtd), $maxStock);

        $sql = "INSERT INTO cart (fk_id_user, fk_id_product, qtd)
                VALUES (:uid, :pid, :qtd)
                ON DUPLICATE KEY UPDATE qtd = LEAST(qtd + :qtdUpdate, :maxStock)";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':uid'       => $userId,
            ':pid'       => $productId,
            ':qtd'       => $addQtd,
            ':qtdUpdate' => $addQtd,
            ':maxStock'  => $maxStock,
        ]);
    }

    public function updateQuantity(int $cartId, int $userId, int $qtd): bool
    {
        if ($qtd <= 0) {
            return $this->removeItem($cartId, $userId);
        }

        $sql = "UPDATE cart c
                INNER JOIN product p ON p.id_product = c.fk_id_product
                SET c.qtd = LEAST(:qtd, p.stock)
                WHERE c.id_cart = :cid AND c.fk_id_user = :uid";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':qtd' => $qtd,
            ':cid' => $cartId,
            ':uid' => $userId,
        ]);
    }

    public function removeItem(int $cartId, int $userId): bool
    {
        $sql = "DELETE FROM cart WHERE id_cart = :cid AND fk_id_user = :uid";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':cid' => $cartId,
            ':uid' => $userId,
        ]);
    }

    public function clearCart(int $userId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM cart WHERE fk_id_user = :uid");
        return $stmt->execute([':uid' => $userId]);
    }
}
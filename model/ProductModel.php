<?php

class ProductModel extends Model
{
    private TagModel $tagModel;

    public function __construct()
    {
        parent::__construct();
        $this->tagModel = new TagModel();
    }

    public function findAll(?int $categoryId = null, ?int $brandId = null): array
    {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM product p
                INNER JOIN category c ON c.id_category = p.fk_id_category
                INNER JOIN brand b ON b.id_brand = p.fk_id_brand
                WHERE 1=1";
        $params = [];

        if ($categoryId) {
            $sql .= " AND p.fk_id_category = :catId";
            $params[':catId'] = $categoryId;
        }

        if ($brandId) {
            $sql .= " AND p.fk_id_brand = :brandId";
            $params[':brandId'] = $brandId;
        }

        $sql .= " ORDER BY p.id_product DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $products = [];
        foreach ($rows as $row) {
            $dto = ProductDTO::fromDatabase($row);
            $dto->tags = $this->tagModel->findByProductId($dto->productId);
            $dto->tagIds = array_map(fn(TagDTO $t) => $t->tagId, $dto->tags);
            $products[] = $dto;
        }

        return $products;
    }

    public function findById(int $id): ?ProductDTO
    {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM product p
                INNER JOIN category c ON c.id_category = p.fk_id_category
                INNER JOIN brand b ON b.id_brand = p.fk_id_brand
                WHERE p.id_product = :id LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $dto = ProductDTO::fromDatabase($row);
        $dto->tags = $this->tagModel->findByProductId($dto->productId);
        $dto->tagIds = array_map(fn(TagDTO $t) => $t->tagId, $dto->tags);

        return $dto;
    }

    public function save(ProductDTO $dto): bool
    {
        try {
            $this->db->beginTransaction();

            if ($dto->productId) {
                $sql = "UPDATE product
                        SET fk_id_category = :cat, fk_id_brand = :brand, name = :name,
                            description = :desc, price = :price, stock = :stock,
                            image_path = :img, updated_at = NOW()
                        WHERE id_product = :id";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    ':cat'   => $dto->categoryId,
                    ':brand' => $dto->brandId,
                    ':name'  => $dto->productName,
                    ':desc'  => $dto->productDescription,
                    ':price' => $dto->productPrice,
                    ':stock' => $dto->productStock,
                    ':img'   => $dto->productImage,
                    ':id'    => $dto->productId,
                ]);
                $productId = $dto->productId;
            } else {
                $sql = "INSERT INTO product
                            (fk_id_category, fk_id_brand, name, description, price, stock, image_path)
                        VALUES
                            (:cat, :brand, :name, :desc, :price, :stock, :img)";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([
                    ':cat'   => $dto->categoryId,
                    ':brand' => $dto->brandId,
                    ':name'  => $dto->productName,
                    ':desc'  => $dto->productDescription,
                    ':price' => $dto->productPrice,
                    ':stock' => $dto->productStock,
                    ':img'   => $dto->productImage,
                ]);
                $productId = (int)$this->db->lastInsertId();
            }

            $delStmt = $this->db->prepare("DELETE FROM product_tag WHERE fk_id_product = :pid");
            $delStmt->execute([':pid' => $productId]);

            if (!empty($dto->tagIds)) {
                $insStmt = $this->db->prepare("INSERT INTO product_tag (fk_id_product, fk_id_tag) VALUES (:pid, :tid)");
                foreach (array_unique($dto->tagIds) as $tagId) {
                    $insStmt->execute([':pid' => $productId, ':tid' => (int)$tagId]);
                }
            }

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            Logger::log('product', 'save_error', $e->getMessage());
            return false;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM product WHERE id_product = :id");
        return $stmt->execute([':id' => $id]);
    }
}
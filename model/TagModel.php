<?php

class TagModel extends Model
{
    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM tag ORDER BY name ASC");
        $rows = $stmt->fetchAll();

        return array_map(fn(array $row) => TagDTO::fromDatabase($row), $rows);
    }

    public function findByProductId(int $productId): array
    {
        $sql = "SELECT t.* FROM tag t
                INNER JOIN product_tag pt ON pt.fk_id_tag = t.id_tag
                WHERE pt.fk_id_product = :productId
                ORDER BY t.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':productId' => $productId]);
        $rows = $stmt->fetchAll();

        return array_map(fn(array $row) => TagDTO::fromDatabase($row), $rows);
    }

    public function save(TagDTO $dto): bool
    {
        if ($dto->tagId) {
            $stmt = $this->db->prepare("UPDATE tag SET name = :name WHERE id_tag = :id");
            return $stmt->execute([':name' => $dto->tagName, ':id' => $dto->tagId]);
        }

        $stmt = $this->db->prepare("INSERT INTO tag (name) VALUES (:name)");
        return $stmt->execute([':name' => $dto->tagName]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM tag WHERE id_tag = :id");
        return $stmt->execute([':id' => $id]);
    }
}
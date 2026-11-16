<?php

class CategoryModel extends Model
{
    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM category ORDER BY name ASC");
        $rows = $stmt->fetchAll();

        return array_map(fn(array $row) => CategoryDTO::fromDatabase($row), $rows);
    }

    public function findById(int $id): ?CategoryDTO
    {
        $stmt = $this->db->prepare("SELECT * FROM category WHERE id_category = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? CategoryDTO::fromDatabase($row) : null;
    }

    public function save(CategoryDTO $dto): bool
    {
        if ($dto->categoryId) {
            $sql = "UPDATE category SET name = :name, description = :desc WHERE id_category = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':name' => $dto->categoryName,
                ':desc' => $dto->categoryDescription,
                ':id'   => $dto->categoryId,
            ]);
        }

        $sql = "INSERT INTO category (name, description) VALUES (:name, :desc)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name' => $dto->categoryName,
            ':desc' => $dto->categoryDescription,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM category WHERE id_category = :id");
        return $stmt->execute([':id' => $id]);
    }
}
<?php

class BrandModel extends Model
{
    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM brand ORDER BY name ASC");
        $rows = $stmt->fetchAll();

        return array_map(fn(array $row) => BrandDTO::fromDatabase($row), $rows);
    }

    public function findById(int $id): ?BrandDTO
    {
        $stmt = $this->db->prepare("SELECT * FROM brand WHERE id_brand = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? BrandDTO::fromDatabase($row) : null;
    }

    public function save(BrandDTO $dto): bool
    {
        if ($dto->brandId) {
            $sql = "UPDATE brand SET name = :name, city = :city, bio = :bio WHERE id_brand = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':name' => $dto->brandName,
                ':city' => $dto->brandCity,
                ':bio'  => $dto->brandBio,
                ':id'   => $dto->brandId,
            ]);
        }

        $sql = "INSERT INTO brand (name, city, bio) VALUES (:name, :city, :bio)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name' => $dto->brandName,
            ':city' => $dto->brandCity,
            ':bio'  => $dto->brandBio,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM brand WHERE id_brand = :id");
        return $stmt->execute([':id' => $id]);
    }
}
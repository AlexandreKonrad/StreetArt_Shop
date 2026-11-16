<?php

class CategoryDTO
{
    public ?int $categoryId          = null;
    public string $categoryName      = '';
    public string $categoryDescription = '';

    public static function fromRequest(array $data): self
    {
        $dto                      = new self();
        $dto->categoryId          = !empty($data['categoryId']) ? (int)$data['categoryId'] : null;
        $dto->categoryName        = trim($data['categoryName'] ?? '');
        $dto->categoryDescription = trim($data['categoryDescription'] ?? '');

        return $dto;
    }

    public static function fromDatabase(array $row): self
    {
        $dto                      = new self();
        $dto->categoryId          = (int)$row['id_category'];
        $dto->categoryName        = $row['name'];
        $dto->categoryDescription = $row['description'] ?? '';

        return $dto;
    }
}
<?php

class ProductDTO
{
    public ?int $productId            = null;
    public int $categoryId            = 0;
    public int $brandId               = 0;
    public string $productName        = '';
    public string $productDescription = '';
    public float $productPrice        = 0.0;
    public int $productStock          = 0;
    public string $productImage       = 'uploads/products/default.png';

    public string $categoryName       = '';
    public string $brandName          = '';
    public array $tagIds              = [];
    public array $tags                = [];

    public static function fromRequest(array $data): self
    {
        $dto                     = new self();
        $dto->productId          = !empty($data['productId']) ? (int)$data['productId'] : null;
        $dto->categoryId         = (int)($data['categoryId'] ?? 0);
        $dto->brandId            = (int)($data['brandId'] ?? 0);
        $dto->productName        = trim($data['productName'] ?? '');
        $dto->productDescription = trim($data['productDescription'] ?? '');
        $dto->productPrice       = (float)str_replace(',', '.', $data['productPrice'] ?? '0');
        $dto->productStock       = (int)($data['productStock'] ?? 0);
        $dto->tagIds             = isset($data['tagIds']) && is_array($data['tagIds'])
                                    ? array_map('intval', $data['tagIds'])
                                    : [];

        return $dto;
    }

    public static function fromDatabase(array $row): self
    {
        $dto                     = new self();
        $dto->productId          = (int)$row['id_product'];
        $dto->categoryId         = (int)$row['fk_id_category'];
        $dto->brandId            = (int)$row['fk_id_brand'];
        $dto->productName        = $row['name'];
        $dto->productDescription = $row['description'];
        $dto->productPrice       = (float)$row['price'];
        $dto->productStock       = (int)$row['stock'];
        $dto->productImage       = $row['image_path'] ?: 'uploads/products/default.png';
        $dto->categoryName       = $row['category_name'] ?? '';
        $dto->brandName          = $row['brand_name'] ?? '';

        return $dto;
    }
}
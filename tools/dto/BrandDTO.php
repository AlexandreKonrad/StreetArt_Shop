<?php

class BrandDTO
{
    public ?int $brandId   = null;
    public string $brandName = '';
    public string $brandCity = '';
    public string $brandBio  = '';

    public static function fromRequest(array $data): self
    {
        $dto            = new self();
        $dto->brandId   = !empty($data['brandId']) ? (int)$data['brandId'] : null;
        $dto->brandName = trim($data['brandName'] ?? '');
        $dto->brandCity = trim($data['brandCity'] ?? '');
        $dto->brandBio  = trim($data['brandBio'] ?? '');

        return $dto;
    }

    public static function fromDatabase(array $row): self
    {
        $dto            = new self();
        $dto->brandId   = (int)$row['id_brand'];
        $dto->brandName = $row['name'];
        $dto->brandCity = $row['city'] ?? '';
        $dto->brandBio  = $row['bio'] ?? '';

        return $dto;
    }
}
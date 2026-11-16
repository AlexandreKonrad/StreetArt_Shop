<?php

class CartDTO
{
    public ?int $cartId         = null;
    public int $userId          = 0;
    public int $productId       = 0;
    public int $cartQtd         = 1;

    public string $productName  = '';
    public float $productPrice  = 0.0;
    public int $productStock    = 0;
    public string $productImage = 'uploads/products/default.png';
    public string $brandName    = '';

    public static function fromDatabase(array $row): self
    {
        $dto               = new self();
        $dto->cartId       = (int)$row['id_cart'];
        $dto->userId       = (int)$row['fk_id_user'];
        $dto->productId    = (int)$row['fk_id_product'];
        $dto->cartQtd      = (int)$row['qtd'];
        $dto->productName  = $row['product_name'] ?? '';
        $dto->productPrice = (float)($row['product_price'] ?? 0);
        $dto->productStock = (int)($row['product_stock'] ?? 0);
        $dto->productImage = !empty($row['product_image']) ? $row['product_image'] : 'uploads/products/default.png';
        $dto->brandName    = $row['brand_name'] ?? '';

        return $dto;
    }

    public function toArray(): array
    {
        return [
            'cartId'       => $this->cartId,
            'userId'       => $this->userId,
            'productId'    => $this->productId,
            'cartQtd'      => $this->cartQtd,
            'productName'  => $this->productName,
            'productPrice' => $this->productPrice,
            'productStock' => $this->productStock,
            'productImage' => BASE_URL . '/' . $this->productImage,
            'brandName'    => $this->brandName,
            'subtotal'     => round($this->productPrice * $this->cartQtd, 2),
        ];
    }
}
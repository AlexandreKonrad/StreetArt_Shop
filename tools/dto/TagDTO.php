<?php

class TagDTO
{
    public ?int $tagId    = null;
    public string $tagName = '';

    public static function fromRequest(array $data): self
    {
        $dto          = new self();
        $dto->tagId   = !empty($data['tagId']) ? (int)$data['tagId'] : null;
        $dto->tagName = trim($data['tagName'] ?? '');

        return $dto;
    }

    public static function fromDatabase(array $row): self
    {
        $dto          = new self();
        $dto->tagId   = (int)$row['id_tag'];
        $dto->tagName = $row['name'];

        return $dto;
    }
}
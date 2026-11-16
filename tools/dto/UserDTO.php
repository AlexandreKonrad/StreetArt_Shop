<?php

class UserDTO
{
    public ?int $userId         = null;
    public string $userName     = '';
    public string $userEmail    = '';
    public string $userPassword = '';
    public string $userAvatar   = 'uploads/avatars/default.png';
    public UserRole $userRole   = UserRole::CLIENT;
    public int $userAcceptTerms = 0;

    public static function fromRequest(array $data): self
    {
        $dto                  = new self();
        $dto->userId          = isset($data['userId']) ? (int)$data['userId'] : null;
        $dto->userName        = trim($data['userName'] ?? '');
        $dto->userEmail       = trim(strtolower($data['userEmail'] ?? ''));
        $dto->userPassword    = $data['userPassword'] ?? '';
        $dto->userAcceptTerms = isset($data['userAcceptTerms']) ? 1 : 0;

        return $dto;
    }

    public static function fromDatabase(array $row): self
    {
        $dto                  = new self();
        $dto->userId          = (int)$row['id_user'];
        $dto->userName        = $row['name'];
        $dto->userEmail       = $row['email'];
        $dto->userPassword    = $row['password'];
        $dto->userAvatar      = $row['avatar_path'];
        $dto->userRole        = UserRole::fromString($row['role']);
        $dto->userAcceptTerms = (int)$row['accept_terms'];

        return $dto;
    }
}
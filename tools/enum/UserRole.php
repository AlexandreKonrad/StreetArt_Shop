<?php

enum UserRole: string
{
    case CLIENT = 'CLIENT';
    case ADMIN  = 'ADMIN';

    public function label(): string
    {
        return match($this) {
            self::CLIENT => 'Cliente',
            self::ADMIN  => 'Administrador',
        };
    }

    public static function fromString(?string $value): self
    {
        return self::tryFrom(strtoupper((string)$value)) ?? self::CLIENT;
    }
}
<?php

namespace App\Domain\Identity\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Company = 'company';
    case Candidate = 'candidate';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Company => 'Company',
            self::Candidate => 'Candidate',
        };
    }
}

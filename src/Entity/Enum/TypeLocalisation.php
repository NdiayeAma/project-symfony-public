<?php

namespace App\Entity\Enum;

enum TypeLocalisation: string
{
    case SALON = 'SALON';
    case HALL = 'HALL';
    case STAND = 'STAND';

    public function getLabel(): string
    {
        return match($this) {
            self::SALON => 'Salon',
            self::HALL => 'Hall',
            self::STAND => 'Stand',
        };
    }
} 
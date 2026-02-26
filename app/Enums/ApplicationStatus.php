<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case DRAFT = 'draft';
    case APPLIED = 'applied';
    case INTERVIEW = 'interview';
    case TECHNICAL_TEST = 'technical_test';
    case OFFER = 'offer';
    case REJECTED = 'rejected';
    case WITHDRAWN = 'withdrawn';

    public function getLabel(): string
    {
        return match($this) {
            self::DRAFT => 'Borrador',
            self::APPLIED => 'Aplicado',
            self::INTERVIEW => 'Entrevista',
            self::TECHNICAL_TEST => 'Prueba Técnica',
            self::OFFER => 'Oferta',
            self::REJECTED => 'Rechazado',
            self::WITHDRAWN => 'Retirado',
        };
    }

    public function getColor(): string
    {
        return match($this) {
            self::DRAFT => 'gray',
            self::APPLIED => 'info',
            self::INTERVIEW => 'primary',
            self::TECHNICAL_TEST => 'warning',
            self::OFFER => 'success',
            self::REJECTED => 'danger',
            self::WITHDRAWN => 'gray',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn($case) => [$case->value => $case->getLabel()])
            ->toArray();
    }
}

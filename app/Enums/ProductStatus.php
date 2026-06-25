<?php

namespace App\Enums;

enum ProductStatus: string
{
    case Active   = 'active';
    case Inactive = 'inactive';
    case Draft    = 'draft';

    public function label(): string
    {
        return match($this) {
            self::Active   => 'bi-check-circle-fill',
            self::Inactive => 'bi-x-circle-fill',
            self::Draft    => 'bi-pencil-fill',
        };
    }

    public function canBePublished(): bool
    {
        return $this === self::Draft || $this === self::Inactive;
    }

    public static function options(): array
    {
        return array_map(
            fn($case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }
}

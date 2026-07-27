<?php

declare(strict_types=1);

namespace App\Enum;

enum ConsultationStatus: string
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Closed = 'closed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Черновик',
            self::Approved => 'Утверждён',
            self::Closed => 'Завершён',
            self::Cancelled => 'Отменён',
        };
    }
}

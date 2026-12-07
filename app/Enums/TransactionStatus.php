<?php

declare(strict_types=1);

namespace App\Enums;

enum TransactionStatus: string
{
    // Values match the transactions migration's enum column exactly.
    case Completed = 'Completed';
    case Pending = 'Pending';
    case Failed = 'Failed';
    case Cancelled = 'Cancelled';

    public function label(): string
    {
        return $this->value;
    }

    public function isCompleted(): bool
    {
        return $this === self::Completed;
    }

    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    public function isFailed(): bool
    {
        return $this === self::Failed;
    }

    public function isCancelled(): bool
    {
        return $this === self::Cancelled;
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}

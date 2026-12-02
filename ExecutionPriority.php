<?php

namespace App\Enums;

enum ExecutionPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';
    case Critical = 'critical';

    /**
     * Get the human readable label for the priority.
     */
    public function label(): string
    {
        return ucfirst($this->value);
    }

    /**
     * Get the Tailwind classes used to render the priority text.
     */
    public function textClasses(): string
    {
        return match ($this) {
            self::Low => 'text-slate-500',
            self::Medium => 'text-sky-700',
            self::High => 'text-amber-700',
            self::Critical => 'text-rose-700 font-semibold',
        };
    }
}

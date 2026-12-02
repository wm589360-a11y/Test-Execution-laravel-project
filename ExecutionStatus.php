<?php

namespace App\Enums;

enum ExecutionStatus: string
{
    case Pending = 'pending';
    case Passed = 'passed';
    case Failed = 'failed';
    case Blocked = 'blocked';
    case Skipped = 'skipped';

    /**
     * Get the human readable label for the status.
     */
    public function label(): string
    {
        return ucfirst($this->value);
    }

    /**
     * Get the Tailwind classes used to render the status badge.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-slate-100 text-slate-700 ring-slate-500/20',
            self::Passed => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            self::Failed => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            self::Blocked => 'bg-amber-50 text-amber-800 ring-amber-600/20',
            self::Skipped => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        };
    }
}

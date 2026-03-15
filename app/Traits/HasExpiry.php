<?php

namespace App\Traits;

use Carbon\Carbon;

trait HasExpiry
{
    public function isExpired(): bool
    {
        if (!$this->expiry_date) return false;

        return Carbon::parse($this->expiry_date)->isPast();
    }

    public function daysLeft(): ?int
    {
        if (!$this->expiry_date) return null;

        return Carbon::now()->diffInDays(
            Carbon::parse($this->expiry_date),
            false
        );
    }

    public function isExpiringIn(int $days): bool
    {
        if (!$this->expiry_date) return false;

        return $this->daysLeft() !== null &&
        
               $this->daysLeft() >= 0 &&
               $this->daysLeft() <= $days;
    }

    public function expiryStatus(): string
    {
        if (!$this->expiry_date) return 'no-expiry';

        if ($this->isExpired()) return 'expired';

        if ($this->isExpiringIn(30)) return 'expiring';

        return 'valid';
    }
}

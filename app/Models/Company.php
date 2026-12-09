<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    public const SLA_TIER_MAP = [
        'Gold'   => 120,
        'Silver' => 240,
        'Bronze' => 480,
    ];

    protected $fillable = [
        'name',
        'contract_tier',
        'sla_response_minutes',
    ];

    public static function slaForTier(string $tier): int
    {
        return self::SLA_TIER_MAP[$tier] ?? 480;
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'company_id',
        'asset_id',
        'client_id',
        'tech_id',
        'category',
        'priority',
        'impact',
        'urgency',
        'priority_score',
        'status',
        'description',
        'root_cause',
        'actions_taken',
        'worklog_notes',
        'sla_breached',
        'assigned_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'impact'         => 'integer',
            'urgency'        => 'integer',
            'priority_score' => 'integer',
            'actions_taken'  => 'array',
            'sla_breached'   => 'boolean',
            'assigned_at'    => 'datetime',
            'resolved_at'    => 'datetime',
        ];
    }

    public function getAgingBonusAttribute(): int
    {
        $slaMinutes = max(1, (int) ($this->company?->sla_response_minutes ?? 240));
        $elapsedMinutes = $this->created_at
            ? max(0, (int) $this->created_at->diffInMinutes(now(), false))
            : 0;

        return (int) floor(($elapsedMinutes / $slaMinutes) * 10);
    }

    public function getEffectiveScoreAttribute(): int
    {
        return (int) ($this->priority_score ?? 9) + $this->aging_bonus;
    }

    public function effectiveScore(): int
    {
        return $this->effective_score;
    }

    /**
     * Deterministic DB-agnostic comparator: highest effective_score DESC, oldest created_at ASC, id ASC.
     */
    public static function compareByEffectiveScore(self $a, self $b): int
    {
        $scoreComparison = $b->effective_score <=> $a->effective_score;
        if ($scoreComparison !== 0) {
            return $scoreComparison;
        }

        $timeA = $a->created_at?->getTimestamp() ?? 0;
        $timeB = $b->created_at?->getTimestamp() ?? 0;
        if ($timeA !== $timeB) {
            return $timeA <=> $timeB;
        }

        return ($a->id ?? 0) <=> ($b->id ?? 0);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tech_id');
    }
}

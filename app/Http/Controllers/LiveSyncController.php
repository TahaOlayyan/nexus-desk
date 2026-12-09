<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class LiveSyncController extends Controller
{
    /**
     * Return a lightweight role-scoped MD5 state fingerprint (100% MySQL & SQLite compatible).
     */
    public function state(): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $unreadNotifications = Schema::hasTable('notifications')
            ? $user->unreadNotifications()->count()
            : 0;

        $fingerprintPayload = match ($user->role) {
            'admin' => $this->buildAdminFingerprint($unreadNotifications),
            'tech'  => $this->buildTechFingerprint($user, $unreadNotifications),
            default => $this->buildClientFingerprint($user, $unreadNotifications),
        };

        return response()
            ->json(['hash' => md5($fingerprintPayload)])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    private function buildAdminFingerprint(int $unreadNotifications): string
    {
        $stats = Ticket::query()
            ->selectRaw("
                COUNT(*) as total_count,
                MAX(updated_at) as max_updated_at,
                COALESCE(SUM(CASE WHEN status = 'Open' THEN 1 ELSE 0 END), 0) as open_count,
                COALESCE(SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END), 0) as active_count,
                COALESCE(SUM(CASE WHEN status = 'Escalated' THEN 1 ELSE 0 END), 0) as escalated_count,
                COALESCE(SUM(CASE WHEN sla_breached = 1 THEN 1 ELSE 0 END), 0) as breached_count,
                COALESCE(SUM(COALESCE(tech_id, 0)), 0) as tech_sum
            ")
            ->first();

        $companiesCount = Company::count();

        return implode('|', [
            'admin',
            (int) ($stats->total_count ?? 0),
            (string) ($stats->max_updated_at ?? ''),
            (int) ($stats->open_count ?? 0),
            (int) ($stats->active_count ?? 0),
            (int) ($stats->escalated_count ?? 0),
            (int) ($stats->breached_count ?? 0),
            (int) ($stats->tech_sum ?? 0),
            $unreadNotifications,
            $companiesCount,
        ]);
    }

    private function buildTechFingerprint(User $user, int $unreadNotifications): string
    {
        $stats = Ticket::query()
            ->selectRaw("
                COALESCE(SUM(CASE WHEN status IN ('Open', 'In Progress') THEN 1 ELSE 0 END), 0) as active_pool_count,
                COALESCE(SUM(CASE WHEN status = 'Open' THEN 1 ELSE 0 END), 0) as open_count,
                COALESCE(SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END), 0) as in_progress_count,
                COALESCE(SUM(CASE WHEN status = 'In Progress' AND tech_id = ? THEN id ELSE 0 END), 0) as my_active_ticket_id,
                MAX(updated_at) as max_updated_at
            ", [$user->id])
            ->first();

        return implode('|', [
            'tech',
            $user->id,
            (int) ($stats->active_pool_count ?? 0),
            (int) ($stats->open_count ?? 0),
            (int) ($stats->in_progress_count ?? 0),
            (int) ($stats->my_active_ticket_id ?? 0),
            (string) ($stats->max_updated_at ?? ''),
            $unreadNotifications,
        ]);
    }

    private function buildClientFingerprint(User $user, int $unreadNotifications): string
    {
        $companyId = (int) ($user->company_id ?? 0);

        $stats = Ticket::query()
            ->where('company_id', $companyId)
            ->selectRaw("
                COUNT(*) as total_count,
                MAX(updated_at) as max_updated_at,
                COALESCE(SUM(CASE WHEN status = 'Open' THEN 1 ELSE 0 END), 0) as open_count,
                COALESCE(SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END), 0) as active_count,
                COALESCE(SUM(CASE WHEN status = 'Escalated' THEN 1 ELSE 0 END), 0) as escalated_count,
                COALESCE(SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END), 0) as resolved_count,
                COALESCE(SUM(COALESCE(tech_id, 0)), 0) as tech_sum
            ")
            ->first();

        return implode('|', [
            'client',
            $companyId,
            (int) ($stats->total_count ?? 0),
            (string) ($stats->max_updated_at ?? ''),
            (int) ($stats->open_count ?? 0),
            (int) ($stats->active_count ?? 0),
            (int) ($stats->escalated_count ?? 0),
            (int) ($stats->resolved_count ?? 0),
            (int) ($stats->tech_sum ?? 0),
            $unreadNotifications,
        ]);
    }
}

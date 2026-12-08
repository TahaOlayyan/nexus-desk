@php
    $bellUser = Auth::user();
    $hasNotificationsTable = \Illuminate\Support\Facades\Schema::hasTable('notifications');
    $unreadNotificationsCount = ($bellUser && $hasNotificationsTable)
        ? $bellUser->unreadNotifications()->count()
        : 0;
    $recentNotifications = ($bellUser && $hasNotificationsTable)
        ? $bellUser->notifications()->latest()->limit(10)->get()
        : collect();
@endphp

<div class="relative no-print" data-notification-bell>
    <button
        type="button"
        data-bell-trigger
        aria-label="Toggle Notifications"
        aria-expanded="false"
        class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/[0.06] hover:bg-white/[0.11] border border-slate-300/15 text-slate-200 hover:text-white transition cursor-pointer focus:outline-none focus:border-teal-400/60 focus:ring-2 focus:ring-teal-400/20"
    >
        <i data-lucide="bell" class="w-4 h-4"></i>

        @if($unreadNotificationsCount > 0)
            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white font-mono tabular-nums text-[10px] font-bold flex items-center justify-center shadow-[0_0_14px_rgba(244,63,94,0.6)] ring-2 ring-[#09181F]">
                {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
            </span>
        @endif
    </button>

    <!-- Frosted Petrol-Glass Dropdown Panel -->
    <div
        data-bell-dropdown
        class="hidden fixed inset-x-3 top-16 sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2.5 sm:w-96 bg-[#0B1C23]/95 backdrop-blur-2xl border border-slate-200/15 ring-1 ring-inset ring-white/[0.06] rounded-2xl shadow-2xl z-50 overflow-hidden"
    >
        <div class="px-4 py-3.5 border-b border-slate-200/10 bg-[#08151B]/90 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-[#F8FAFC]">Notifications</span>
                @if($unreadNotificationsCount > 0)
                    <span class="px-2 py-0.5 rounded-full font-mono tabular-nums text-[10px] font-bold bg-teal-500/15 text-teal-200 border border-teal-400/30 shadow-[0_0_12px_rgba(20,184,166,0.2)]">
                        {{ $unreadNotificationsCount }} unread
                    </span>
                @endif
            </div>

            @if($unreadNotificationsCount > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1 text-[11px] font-semibold text-teal-300 hover:text-teal-200 transition cursor-pointer">
                        <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                        <span>Mark all as read</span>
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto divide-y divide-slate-200/[0.07]">
            @forelse($recentNotifications as $notification)
                @php
                    $nData = is_array($notification->data) ? $notification->data : [];
                    $nType = $nData['type'] ?? 'info';
                    $isUnread = is_null($notification->read_at);

                    $typeConfig = match ($nType) {
                        'danger'  => ['icon' => 'flame',          'badge' => 'bg-rose-500/15 text-rose-300 border-rose-400/30'],
                        'warning' => ['icon' => 'alert-triangle', 'badge' => 'bg-amber-500/15 text-amber-300 border-amber-400/30'],
                        'success' => ['icon' => 'check-circle-2', 'badge' => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30'],
                        default   => ['icon' => 'info',           'badge' => 'bg-teal-500/15 text-teal-200 border-teal-400/30'],
                    };
                @endphp
                <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="block">
                    @csrf
                    <button
                        type="submit"
                        class="w-full text-left px-4 py-3.5 hover:bg-teal-400/[0.08] transition flex items-start gap-3 cursor-pointer {{ $isUnread ? 'bg-teal-500/[0.07]' : 'opacity-80' }}"
                    >
                        <div class="w-8 h-8 rounded-lg border flex items-center justify-center shrink-0 mt-0.5 {{ $typeConfig['badge'] }}">
                            <i data-lucide="{{ $typeConfig['icon'] }}" class="w-4 h-4"></i>
                        </div>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-semibold text-[#F8FAFC] truncate">
                                    {{ $nData['title'] ?? 'System Update' }}
                                </span>
                                @if(!empty($nData['ticket_code']))
                                    <span class="font-mono tabular-nums text-[10px] font-semibold px-1.5 py-0.5 rounded bg-[#061015] text-teal-300 border border-slate-300/15 shrink-0">
                                        {{ $nData['ticket_code'] }}
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-[#94A3B8] mt-1 leading-relaxed line-clamp-2">
                                {{ $nData['message'] ?? '' }}
                            </p>

                            <div class="flex items-center justify-between mt-1.5">
                                <span class="text-[11px] text-slate-500">
                                    {{ $notification->created_at?->diffForHumans() }}
                                </span>
                                @if($isUnread)
                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-teal-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-teal-400 shadow-[0_0_8px_rgba(45,212,191,0.8)]"></span>
                                        New
                                    </span>
                                @endif
                            </div>
                        </div>
                    </button>
                </form>
            @empty
                <div class="px-6 py-10 text-center">
                    <div class="w-10 h-10 rounded-xl bg-[#08151B] border border-slate-300/10 flex items-center justify-center mx-auto mb-2.5 text-slate-500">
                        <i data-lucide="bell-off" class="w-5 h-5"></i>
                    </div>
                    <p class="text-xs font-semibold text-[#E2E8F0]">All caught up</p>
                    <p class="text-[11px] text-[#94A3B8] mt-0.5">Ticket dispatches, escalations, and resolutions appear here.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@once
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bellContainers = document.querySelectorAll('[data-notification-bell]');

        bellContainers.forEach(function (container) {
            const trigger = container.querySelector('[data-bell-trigger]');
            const dropdown = container.querySelector('[data-bell-dropdown]');

            if (!trigger || !dropdown) return;

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = dropdown.classList.contains('hidden');

                document.querySelectorAll('[data-bell-dropdown]').forEach(function (panel) {
                    panel.classList.add('hidden');
                });
                document.querySelectorAll('[data-bell-trigger]').forEach(function (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                });

                if (isHidden) {
                    dropdown.classList.remove('hidden');
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });
        });

        document.addEventListener('click', function (e) {
            bellContainers.forEach(function (container) {
                if (!container.contains(e.target)) {
                    const dropdown = container.querySelector('[data-bell-dropdown]');
                    const trigger = container.querySelector('[data-bell-trigger]');
                    if (dropdown) dropdown.classList.add('hidden');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[data-bell-dropdown]').forEach(function (panel) {
                    panel.classList.add('hidden');
                });
                document.querySelectorAll('[data-bell-trigger]').forEach(function (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                });
            }
        });
    });
</script>
@endonce

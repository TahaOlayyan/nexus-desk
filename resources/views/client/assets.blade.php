@extends('layouts.client')

@section('title', 'My Assets')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">My Assets</h1>
    <p class="text-sm text-[#94A3B8] mt-1">Infrastructure and devices assigned to {{ Auth::user()->company->name }}</p>
</div>

<div class="bg-[#0B1B22]/85 backdrop-blur-md border border-slate-300/10 ring-1 ring-inset ring-white/[0.04] rounded-2xl overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.28)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#08151B] text-slate-400 text-[11px] font-semibold uppercase border-b border-slate-200/10 tracking-wider">
                <tr>
                    <th class="px-6 py-3.5">Asset Name</th>
                    <th class="px-6 py-3.5">Serial Number</th>
                    <th class="px-6 py-3.5">Type</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Added On</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/[0.07] text-[#E2E8F0]">
                @forelse ($assets as $asset)
                    @php
                        $categoryMeta = match ($asset->category) {
                            'Network'  => ['icon' => 'network',    'badge' => 'bg-teal-500/15 text-teal-200 border-teal-400/30'],
                            'Security' => ['icon' => 'shield',     'badge' => 'bg-cyan-500/15 text-cyan-200 border-cyan-400/30'],
                            'Software' => ['icon' => 'app-window', 'badge' => 'bg-sky-500/15 text-sky-300 border-sky-400/30'],
                            'Hardware' => ['icon' => 'server',     'badge' => 'bg-slate-200/10 text-slate-200 border-slate-300/25'],
                            default    => ['icon' => 'cpu',        'badge' => 'bg-white/[0.06] text-slate-200 border-slate-300/20'],
                        };

                        $normalizedStatus = match ($asset->status) {
                            'Active'            => 'Operational',
                            'Under Maintenance' => 'Maintenance',
                            'Retired'           => 'Faulty',
                            default             => $asset->status,
                        };

                        $statusBadge = match ($normalizedStatus) {
                            'Operational' => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
                            'Maintenance' => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
                            'Faulty'      => 'bg-rose-500/15 text-rose-300 border-rose-400/30',
                            default       => 'bg-white/[0.06] text-slate-200 border-slate-300/20',
                        };
                    @endphp
                    <tr class="hover:bg-teal-400/[0.04] transition">
                        <td class="px-6 py-4 font-semibold text-[#F8FAFC]">
                            <div class="flex items-center gap-3">
                                <i data-lucide="{{ $categoryMeta['icon'] }}" class="w-4 h-4 text-teal-300 shrink-0"></i>
                                <span>{{ $asset->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono tabular-nums text-teal-300 text-xs font-semibold">{{ $asset->serial_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold border {{ $categoryMeta['badge'] }}">
                                {{ $asset->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusBadge }}">
                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                {{ $normalizedStatus }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-mono tabular-nums text-[#94A3B8] text-xs whitespace-nowrap">{{ $asset->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-[#94A3B8]">No assets found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

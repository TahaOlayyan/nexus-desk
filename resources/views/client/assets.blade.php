@extends('layouts.client')

@section('title', 'My Assets')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold tracking-tight text-[#F8FAFC]">My Assets</h1>
    <p class="text-sm text-[#94AEB8] mt-1">Infrastructure and devices assigned to {{ Auth::user()->company->name }}</p>
</div>

<div class="bg-[#172B35]/78 backdrop-blur-xl border border-white/12 ring-1 ring-inset ring-white/[0.05] rounded-2xl overflow-hidden shadow-[0_10px_32px_rgba(4,12,17,0.28)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#12232C]/90 text-slate-300/80 text-[11px] font-semibold uppercase tracking-wider border-b border-white/10">
                <tr>
                    <th class="px-6 py-3.5">Asset Name</th>
                    <th class="px-6 py-3.5">Serial Number</th>
                    <th class="px-6 py-3.5">Type</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Added On</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.07] text-[#E2ECEF]">
                @forelse ($assets as $asset)
                    @php
                        $categoryIcon = match ($asset->category) {
                            'Network'  => 'network',
                            'Security' => 'shield',
                            'Software' => 'app-window',
                            'Hardware' => 'server',
                            default    => 'cpu',
                        };

                        $normalizedStatus = match ($asset->status) {
                            'Active'            => 'Operational',
                            'Under Maintenance' => 'Maintenance',
                            'Retired'           => 'Faulty',
                            default             => $asset->status,
                        };

                        $statusBadge = match ($normalizedStatus) {
                            'Operational' => ['pill' => 'bg-emerald-400/12 text-emerald-300 border-emerald-400/25', 'dot' => 'bg-emerald-400'],
                            'Maintenance' => ['pill' => 'bg-amber-400/12 text-amber-300 border-amber-400/25',       'dot' => 'bg-amber-400'],
                            'Faulty'      => ['pill' => 'bg-rose-400/14 text-rose-300 border-rose-400/30',          'dot' => 'bg-rose-400'],
                            default       => ['pill' => 'bg-white/[0.07] text-slate-200 border-white/12',           'dot' => 'bg-slate-400'],
                        };
                    @endphp
                    <tr class="hover:bg-teal-300/[0.06] transition-colors duration-150">
                        <td class="px-6 py-4 font-semibold text-[#F8FAFC]">
                            <div class="flex items-center gap-3">
                                <i data-lucide="{{ $categoryIcon }}" class="w-4 h-4 text-teal-300 shrink-0"></i>
                                <span>{{ $asset->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono tabular-nums text-teal-200 text-xs font-semibold">{{ $asset->serial_number }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-white/[0.07] text-slate-200 border border-white/12">
                                {{ $asset->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold border {{ $statusBadge['pill'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $statusBadge['dot'] }}"></span>
                                {{ $normalizedStatus }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-mono tabular-nums text-[#94AEB8] text-xs whitespace-nowrap">{{ $asset->created_at->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-[#94AEB8]">No assets found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

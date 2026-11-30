@extends('layouts.client')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold tracking-tight text-white">My Assets</h1>
    <p class="text-sm text-slate-400 mt-1">Infrastructure and devices assigned to {{ Auth::user()->company->name }}</p>
</div>

<div class="bg-[#0b1222] border border-slate-800/80 rounded-2xl overflow-hidden shadow-xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-950/40 text-slate-400 text-xs uppercase border-b border-slate-800 tracking-wider">
                <tr>
                    <th class="px-6 py-3.5">Asset Name</th>
                    <th class="px-6 py-3.5">Serial Number</th>
                    <th class="px-6 py-3.5">Type</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5">Added On</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800 text-slate-300">
                @forelse ($assets as $asset)
                @php
                    $categoryMeta = match ($asset->category) {
                        'Network'  => ['icon' => 'network',     'badge' => 'bg-cyan-500/10 text-cyan-300 border-cyan-500/25'],
                        'Security' => ['icon' => 'shield',      'badge' => 'bg-violet-500/10 text-violet-300 border-violet-500/25'],
                        'Software' => ['icon' => 'app-window',  'badge' => 'bg-blue-500/10 text-blue-300 border-blue-500/25'],
                        'Hardware' => ['icon' => 'server',      'badge' => 'bg-indigo-500/10 text-indigo-300 border-indigo-500/25'],
                        default    => ['icon' => 'cpu',         'badge' => 'bg-slate-800/50 text-slate-300 border-slate-700'],
                    };

                    $normalizedStatus = match ($asset->status) {
                        'Active'            => 'Operational',
                        'Under Maintenance' => 'Maintenance',
                        'Retired'           => 'Faulty',
                        default             => $asset->status,
                    };

                    $statusBadge = match ($normalizedStatus) {
                        'Operational' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/25',
                        'Maintenance' => 'bg-amber-500/10 text-amber-400 border-amber-500/25',
                        'Faulty'      => 'bg-rose-500/10 text-rose-400 border-rose-500/25',
                        default       => 'bg-slate-800/50 text-slate-300 border-slate-700',
                    };
                @endphp
                <tr class="hover:bg-slate-800/30 transition">
                    <td class="px-6 py-4 font-medium text-white">
                        <div class="flex items-center gap-3">
                            <i data-lucide="{{ $categoryMeta['icon'] }}" class="w-4 h-4 text-blue-400 shrink-0"></i>
                            <span>{{ $asset->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 font-mono text-amber-400/90 text-xs">{{ $asset->serial_number }}</td>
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
                    <td class="px-6 py-4 text-slate-400 text-xs whitespace-nowrap">{{ $asset->created_at->format('Y-m-d') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-500">No assets found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $categoryColors = [
            'Sensor' => ['bar' => 'bg-sky-400', 'text' => 'text-sky-600'],
            'Microcontroller' => ['bar' => 'bg-blue-500', 'text' => 'text-blue-600'],
            'Fertigation' => ['bar' => 'bg-cyan-400', 'text' => 'text-cyan-700'],
            'Network' => ['bar' => 'bg-indigo-500', 'text' => 'text-indigo-600'],
            'Machinery' => ['bar' => 'bg-amber-400', 'text' => 'text-amber-700'],
        ];
        $maxCategoryTotal = max(1, (int) ($categoryStats->max('total') ?? 0));
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Overview</h1>
                <p class="text-sm text-slate-500 mt-1">Sourcing inventory, contractors, and recent hardware at a glance.</p>
            </div>
            <div class="flex items-center gap-2 text-xs text-slate-600 bg-white border border-slate-200 rounded-lg px-3 py-2">
                <i data-lucide="clock" class="w-3.5 h-3.5 text-sky-500"></i>
                Last updated: {{ now()->format('d M Y, H:i') }}
            </div>
        </div>

        <section aria-label="Key metrics">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach ([
                    ['label' => 'Hardware Items', 'value' => $totalHardware, 'icon' => 'package', 'accent' => 'text-sky-600', 'sub' => 'SKUs in catalog', 'route' => 'hardware.index'],
                    ['label' => 'Active Contractors', 'value' => $totalContractors, 'icon' => 'hard-hat', 'accent' => 'text-blue-600', 'sub' => 'Registered companies', 'route' => 'contractors.index'],
                ] as $metric)
                    <div class="group relative bg-[#0f172a] border border-blue-900/60 rounded-2xl p-5 hover:border-blue-700 hover:bg-blue-950/50 transition-all duration-200 overflow-hidden shadow-lg">
                        <div class="relative flex items-center justify-between">
                            <div class="flex items-center justify-center p-2.5 rounded-xl bg-blue-950/90 border border-blue-800/80 {{ $metric['accent'] }}">
                                <i data-lucide="{{ $metric['icon'] }}" class="w-6 h-6"></i>
                            </div>
                            <a href="{{ route($metric['route']) }}" class="inline-flex items-center gap-1 text-xs {{ $metric['accent'] }} hover:underline font-medium">
                                View details <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                        <div class="mt-4">
                            <p class="text-3xl font-extrabold text-white tabular-nums">{{ number_format($metric['value']) }}</p>
                            <p class="mt-1 text-sm font-semibold text-gray-200">{{ $metric['label'] }}</p>
                            <p class="mt-0.5 text-xs text-blue-300/70">{{ $metric['sub'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section aria-label="Quick actions">
            <h2 class="text-sm font-semibold text-slate-700 mb-3">Quick Actions</h2>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('hardware.index') }}" class="group inline-flex items-center gap-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold px-5 py-3 rounded-xl shadow-lg shadow-blue-950/50 transition-all duration-150 hover:-translate-y-0.5">
                    <i data-lucide="package-search" class="w-4 h-4"></i>
                    Browse Hardware Catalog
                </a>
                <a href="{{ route('contractors.index') }}" class="group inline-flex items-center gap-2.5 bg-blue-950 hover:bg-blue-900 border border-blue-700/60 text-white text-sm font-bold px-5 py-3 rounded-xl transition-all duration-150 hover:-translate-y-0.5">
                    <i data-lucide="hard-hat" class="w-4 h-4"></i>
                    View Contractors
                </a>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section class="lg:col-span-2 bg-[#0f172a] border border-blue-900/60 rounded-2xl overflow-hidden shadow-lg" aria-label="Recent hardware">
                <div class="flex items-center justify-between px-6 py-4 border-b border-blue-900/60 bg-blue-950/40">
                    <div class="flex items-center gap-2">
                        <i data-lucide="package" class="w-4 h-4 text-sky-500"></i>
                        <h2 class="text-sm font-semibold text-slate-800">Recent hardware</h2>
                    </div>
                    <span class="text-xs text-slate-500">Latest 5 records</span>
                </div>
                @forelse ($recentHardware as $item)
                    <div class="px-6 py-4 border-b border-slate-100 hover:bg-slate-50 transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $item->item_name }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $item->supplier?->supplier_name ?? 'N/A' }}</p>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-2 text-xs text-slate-500">
                                    <span class="inline-flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3"></i>{{ $item->lead_time_days }} day lead time</span>
                                    <span class="font-semibold text-blue-700">RM {{ number_format((float) $item->unit_cost, 2) }}</span>
                                </div>
                            </div>
                            <span class="flex-shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                {{ $item->category }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-slate-500">
                        <i data-lucide="package-open" class="w-10 h-10 mb-3 opacity-40"></i>
                        <p class="text-sm">No hardware items found.</p>
                    </div>
                @endforelse
            </section>

            <section class="bg-[#0f172a] border border-blue-900/60 rounded-2xl overflow-hidden shadow-lg" aria-label="Hardware by category">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-blue-900/60 bg-blue-950/40">
                    <i data-lucide="pie-chart" class="w-4 h-4 text-sky-500"></i>
                    <h2 class="text-sm font-semibold text-slate-800">Catalog by category</h2>
                </div>
                <div class="px-5 py-4 space-y-4">
                    @forelse ($categoryStats as $category)
                        @php
                            $percent = (int) round(((int) $category->total / $maxCategoryTotal) * 100);
                            $colors = $categoryColors[$category->category] ?? ['bar' => 'bg-slate-500', 'text' => 'text-slate-600'];
                        @endphp
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-medium text-slate-600">{{ $category->category }}</span>
                                <span class="text-xs font-bold {{ $colors['text'] }}">{{ $category->total }}</span>
                            </div>
                            <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $colors['bar'] }} rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No category data available.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ServOps - Summary</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
    </style>
</head>
@php
    $sheetUser = $user ?? session('sheet_user', []);
    $displayName = strtoupper($sheetUser['name'] ?? ($sheetUser['username'] ?? 'USER'));
    $subunit = strtoupper($sheetUser['subunit'] ?? 'MBB');
    $loker = strtoupper($sheetUser['loker'] ?? 'AREA');

    $isNonBlankLabel = function ($val): bool {
        $cleaned = strtoupper(trim((string) $val));
        return $cleaned !== '' && $cleaned !== '-' && $cleaned !== '(BLANK)';
    };

    $filteredSebaranY = collect($sebaran_y ?? [])
        ->filter(fn ($row) => $isNonBlankLabel($row['label'] ?? ''))
        ->values();
    $totalSebaranY = (int) $filteredSebaranY->sum('count');

    $filteredSebaran = collect($sebaran_responsibility ?? [])
        ->filter(function ($row) use ($isNonBlankLabel) {
            $upper = strtoupper(trim((string) ($row['label'] ?? '')));
            return $isNonBlankLabel($upper) && $upper !== 'OA';
        })
        ->values();
    $totalSebaran = (int) $filteredSebaran->sum('count');
    $pembagiSebaran = max(1, $totalSebaran);
@endphp
<body class="min-h-screen bg-[#f4f6f9] text-slate-800">
    <div class="flex min-h-screen w-full">
        {{-- Sidebar Kiri --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 flex w-[180px] shrink-0 flex-col bg-[#0f213a] text-slate-300 transition-transform duration-200 lg:static lg:translate-x-0 -translate-x-full">
            <div class="flex h-14 items-center px-4 border-b border-white/10">
                <a href="{{ route('dashboard') }}" class="text-lg font-bold tracking-tight text-white">
                    ServOps
                </a>
            </div>

            <nav class="flex-1 space-y-1 px-2.5 py-4 text-[13px]">
                <a href="#section-summary" class="nav-link flex items-center gap-2.5 rounded-md bg-white/10 px-3 py-2 font-medium text-white">
                    <svg class="h-4 w-4 shrink-0 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="#section-priority" class="nav-link flex items-center gap-2.5 rounded-md px-3 py-2 text-slate-300 hover:bg-white/5 hover:text-white transition">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5v9a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 16.5v-9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h4.5l1.5 2.5h6L16.5 10H21" />
                    </svg>
                    <span>Inbox Task</span>
                </a>

                <a href="#section-charts" class="nav-link flex items-center gap-2.5 rounded-md px-3 py-2 text-slate-300 hover:bg-white/5 hover:text-white transition">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Report</span>
                </a>

                <a href="#section-sites" class="nav-link flex items-center gap-2.5 rounded-md px-3 py-2 text-slate-300 hover:bg-white/5 hover:text-white transition">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Setting</span>
                </a>
            </nav>
        </aside>

        {{-- Overlay Mobile Sidebar --}}
        <div id="sidebar-overlay" class="fixed inset-0 z-20 hidden bg-black/40 lg:hidden"></div>

        {{-- Konten Utama --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="flex h-14 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button id="sidebar-toggle" type="button" class="rounded-md p-1.5 text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Toggle menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-lg font-semibold text-slate-900">Summary</h1>
                </div>

                <div class="flex items-center gap-4">
                    <button type="button" class="relative rounded-full p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-700" title="Notifikasi">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </button>

                    <div class="hidden sm:block text-right leading-tight">
                        <div class="text-[11px] font-bold tracking-wide text-slate-800">{{ $displayName }}</div>
                        <div class="text-[10px] font-medium uppercase tracking-wider text-slate-400">
                            {{ $subunit }} · {{ $loker }}
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded border border-red-300 bg-white px-2.5 py-1 text-xs font-medium text-red-600 transition hover:bg-red-50"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Body Dashboard --}}
            <main id="section-summary" class="flex-1 space-y-5 p-4 sm:p-6">
                {{-- Greeting --}}
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">
                        Selamat pagi, {{ $displayName }}
                    </h2>
                </div>

                {{-- 4 Kartu KPI --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <button
                        type="button"
                        data-card-filter="total"
                        data-card-title="Total Task - All Order ({{ $loker }})"
                        class="kpi-card group text-left rounded-lg border border-slate-200/80 border-l-4 border-l-[#0d6efd] bg-white p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[#0d6efd]/40"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-500">Total Task</span>
                            <span class="text-[11px] font-medium text-[#0d6efd] opacity-80 group-hover:opacity-100">Lihat data &rarr;</span>
                        </div>
                        <div class="mt-2 text-2xl font-bold text-[#0d6efd]">{{ $summary['total_task'] ?? 0 }}</div>
                    </button>

                    <button
                        type="button"
                        data-card-filter="open"
                        data-card-title="Open Task ({{ $loker }})"
                        class="kpi-card group text-left rounded-lg border border-slate-200/80 border-l-4 border-l-[#dc3545] bg-white p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[#dc3545]/40"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-500">Open Task</span>
                            <span class="text-[11px] font-medium text-[#dc3545] opacity-80 group-hover:opacity-100">Lihat data &rarr;</span>
                        </div>
                        <div class="mt-2 text-2xl font-bold text-[#dc3545]">{{ $summary['open_task'] ?? 0 }}</div>
                    </button>

                    <button
                        type="button"
                        data-card-filter="issue"
                        data-card-title="Issue ({{ $loker }})"
                        class="kpi-card group text-left rounded-lg border border-slate-200/80 border-l-4 border-l-[#f59e0b] bg-white p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[#f59e0b]/40"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-500">Issue</span>
                            <span class="text-[11px] font-medium text-[#f59e0b] opacity-80 group-hover:opacity-100">Lihat data &rarr;</span>
                        </div>
                        <div class="mt-2 text-2xl font-bold text-[#f59e0b]">{{ $summary['issue'] ?? 0 }}</div>
                    </button>

                    <button
                        type="button"
                        data-card-filter="confirmation"
                        data-card-title="Confirmation ({{ $loker }})"
                        class="kpi-card group text-left rounded-lg border border-slate-200/80 border-l-4 border-l-[#10b981] bg-white p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[#10b981]/40"
                    >
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-slate-500">Confirmation</span>
                            <span class="text-[11px] font-medium text-[#10b981] opacity-80 group-hover:opacity-100">Lihat data &rarr;</span>
                        </div>
                        <div class="mt-2 text-2xl font-bold text-[#10b981]">{{ $summary['confirmation'] ?? 0 }}</div>
                    </button>
                </div>

                {{-- Tabel Utama --}}
                <section id="section-priority" class="rounded-lg border border-slate-200/80 bg-white p-4 sm:p-5 shadow-xs">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h3 id="priority-table-title" class="text-sm font-bold text-slate-800">Detail Data</h3>
                        <button
                            id="reset-priority-btn"
                            type="button"
                            class="hidden rounded border border-slate-300 bg-white px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-50"
                        >
                            Reset Tampilan
                        </button>
                    </div>

                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="flex items-center gap-1.5">
                                <select id="priority-entries" class="rounded border border-slate-300 bg-white px-2 py-1 text-xs focus:border-[#0d6efd] focus:outline-none">
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                </select>
                                <span>entries per page</span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <label id="az-filter-label" for="priority-az-filter">Responsibility:</label>
                                <select
                                    id="priority-az-filter"
                                    disabled
                                    class="rounded border border-slate-300 bg-white px-2 py-1 text-xs focus:border-[#0d6efd] focus:outline-none disabled:bg-slate-100 disabled:text-slate-400"
                                >
                                    <option value="">Semua Responsibility</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <label for="priority-search">Search:</label>
                            <input
                                id="priority-search"
                                type="text"
                                class="w-40 sm:w-48 rounded border border-slate-300 px-2.5 py-1 text-xs focus:border-[#0d6efd] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table id="priority-table" class="w-full border-collapse text-left text-xs">
                            <thead>
                                <tr id="priority-thead-row" class="border-y border-slate-200 bg-slate-50/70 font-semibold text-slate-700">
                                    <th class="px-3 py-2.5 whitespace-nowrap">Informasi</th>
                                </tr>
                            </thead>
                            <tbody id="priority-tbody" class="divide-y divide-slate-100 text-slate-700"></tbody>
                        </table>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                        <div id="priority-info">Showing 0 to 0 of 0 entries</div>
                        <div id="priority-pagination" class="flex items-center gap-1"></div>
                    </div>
                </section>

                {{-- Charts: Sebaran Responsibility & Sebaran Region (Kolom Y / District) --}}
                <section id="section-charts" class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                    {{-- Grafik Donat Sebaran Responsibility --}}
                    <div class="lg:col-span-6 rounded-lg border border-slate-200/80 bg-white p-4 sm:p-5 shadow-xs">
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-slate-800">
                                    Sebaran {{ $column_labels['az'] ?? 'Responsibility' }} ({{ $loker }})
                                </h3>
                                <p class="text-[11px] text-slate-400">
                                    Responsibility Order NY On Air
                                </p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                                Total: {{ $totalSebaran }}
                            </span>
                        </div>

                        <div class="mx-auto flex h-[270px] max-w-[360px] items-center justify-center">
                            <canvas id="sebaranDonutChart"></canvas>
                            <p id="sebaranEmptyMsg" class="hidden text-xs text-slate-400">
                                Tidak ada data sebaran responsibility.
                            </p>
                        </div>
                    </div>

                    {{-- Diagram Batang Sebaran Kolom Y (District) --}}
                    <div class="lg:col-span-6 rounded-lg border border-slate-200/80 bg-white p-4 sm:p-5 shadow-xs">
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-bold text-slate-800">
                                    Sebaran Region ({{ $loker }})
                                </h3>
                                <p class="text-[11px] text-slate-400">
                                    Sebaran Order NY On Air District
                                </p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">
                                Total: {{ $totalSebaranY }}
                            </span>
                        </div>

                        <div class="flex h-[270px] w-full items-center justify-center">
                            <canvas id="sebaranYBarChart"></canvas>
                            <p id="sebaranYEmptyMsg" class="hidden text-xs text-slate-400">
                                Tidak ada data sebaran {{ $column_labels['y'] ?? 'kolom Y' }}.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Tabel 2: New Site On Air (Independen dari onClick KPI / Chart) --}}
                <section id="section-sites" class="rounded-lg border border-slate-200/80 bg-white p-4 sm:p-5 shadow-xs">
                    <h3 class="mb-4 text-sm font-bold text-slate-800">New Site On Air</h3>

                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                        <div class="flex items-center gap-1.5">
                            <select id="site-entries" class="rounded border border-slate-300 bg-white px-2 py-1 text-xs focus:border-[#0d6efd] focus:outline-none">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                            </select>
                            <span>entries per page</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <label for="site-search">Search:</label>
                            <input
                                id="site-search"
                                type="text"
                                class="w-40 sm:w-48 rounded border border-slate-300 px-2.5 py-1 text-xs focus:border-[#0d6efd] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-xs">
                            <thead>
                                <tr id="site-thead-row" class="border-y border-slate-200 bg-slate-50/70 font-semibold text-slate-700">
                                    <th data-sort-key="tanggal" class="site-sort-th cursor-pointer select-none px-3 py-2.5 hover:bg-slate-100">
                                        Tanggal On Air <span class="sort-indicator ml-1 text-[10px] text-slate-400">⇅</span>
                                    </th>
                                    <th data-sort-key="siteId" class="site-sort-th cursor-pointer select-none px-3 py-2.5 hover:bg-slate-100">
                                        Site ID <span class="sort-indicator ml-1 text-[10px] text-slate-400">⇅</span>
                                    </th>
                                    <th data-sort-key="nim" class="site-sort-th cursor-pointer select-none px-3 py-2.5 hover:bg-slate-100">
                                        NIM <span class="sort-indicator ml-1 text-[10px] text-slate-400">⇅</span>
                                    </th>
                                    <th data-sort-key="siteName" class="site-sort-th cursor-pointer select-none px-3 py-2.5 hover:bg-slate-100">
                                        Site Name <span class="sort-indicator ml-1 text-[10px] text-slate-400">⇅</span>
                                    </th>
                                    <th data-sort-key="program" class="site-sort-th cursor-pointer select-none px-3 py-2.5 hover:bg-slate-100">
                                        Program <span class="sort-indicator ml-1 text-[10px] text-slate-400">⇅</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="site-tbody" class="divide-y divide-slate-100 text-slate-700"></tbody>
                        </table>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                        <div id="site-info">Showing 0 to 0 of 0 entries</div>
                        <div id="site-pagination" class="flex items-center gap-1"></div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        // Toggle Sidebar Mobile
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const toggleBtn = document.getElementById('sidebar-toggle');

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }

        toggleBtn?.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });
        overlay?.addEventListener('click', closeSidebar);

        // Highlight menu aktif saat diklik
        document.querySelectorAll('.nav-link').forEach((link) => {
            link.addEventListener('click', () => {
                document.querySelectorAll('.nav-link').forEach((el) => {
                    el.classList.remove('bg-white/10', 'font-medium', 'text-white');
                    el.classList.add('text-slate-300');
                });
                link.classList.add('bg-white/10', 'font-medium', 'text-white');
                link.classList.remove('text-slate-300');
                if (window.innerWidth < 1024) closeSidebar();
            });
        });

        // Helper pembanding natural (A-Z / Z-A dan angka)
        function compareValues(valA, valB, dir = 'asc') {
            const a = String(valA ?? '').trim();
            const b = String(valB ?? '').trim();

            if (a === '-' && b !== '-') return 1;
            if (b === '-' && a !== '-') return -1;

            const result = a.localeCompare(b, 'id', { numeric: true, sensitivity: 'base' });
            return dir === 'asc' ? result : -result;
        }

        function isNonBlankLabel(label) {
            const cleaned = String(label ?? '').trim().toUpperCase();
            return cleaned !== '' && cleaned !== '-' && cleaned !== '(BLANK)';
        }

        // Data Tabel Utama & Sebaran Responsibility / Region (dari Google Sheet All Order)
        const sheetDetails = {{ Illuminate\Support\Js::from($details ?? ['total' => [], 'open' => [], 'issue' => [], 'confirmation' => [], 'other' => []]) }};
        const sheetLabels = {{ Illuminate\Support\Js::from($column_labels ?? [
            'b' => 'B', 'd' => 'D', 'f' => 'F', 'h' => 'H', 'i' => 'I',
            'm' => 'M', 'n' => 'N', 'o' => 'O', 'y' => 'Y', 'au' => 'AU', 'av' => 'AV', 'ax' => 'AX', 'az' => 'AZ',
        ]) }};
        const rawSebaran = {{ Illuminate\Support\Js::from($sebaran_responsibility ?? []) }};
        const sebaranResponsibility = (Array.isArray(rawSebaran) ? rawSebaran : []).filter((item) => {
            const upper = String(item.label ?? '').trim().toUpperCase();
            return isNonBlankLabel(upper) && upper !== 'OA';
        });
        const rawSebaranY = {{ Illuminate\Support\Js::from($sebaran_y ?? []) }};
        const sebaranYData = (Array.isArray(rawSebaranY) ? rawSebaranY : []).filter((item) =>
            isNonBlankLabel(item.label)
        );

        let activeMode = null; // null sebelum kartu diklik | 'total' | 'open' | 'issue' | 'confirmation' | 'other'
        let selectedAz = '';
        let selectedDistrict = '';
        let excludeOa = false;
        let priorityPage = 1;
        let prioritySortKey = null;
        let prioritySortDir = 'asc'; // 'asc' | 'desc'

        const priorityTitle = document.getElementById('priority-table-title');
        const resetPriorityBtn = document.getElementById('reset-priority-btn');
        const azFilterLabel = document.getElementById('az-filter-label');
        const priorityAzFilter = document.getElementById('priority-az-filter');
        const priorityTheadRow = document.getElementById('priority-thead-row');
        const priorityTbody = document.getElementById('priority-tbody');
        const prioritySearch = document.getElementById('priority-search');
        const priorityEntries = document.getElementById('priority-entries');
        const priorityInfo = document.getElementById('priority-info');
        const priorityPagination = document.getElementById('priority-pagination');

        function getRawModeRows() {
            if (!activeMode) {
                return [];
            }

            const list = Array.isArray(sheetDetails[activeMode]) ? sheetDetails[activeMode] : [];
            return list
                .filter((item) => {
                    const colB = String(item.b ?? '').trim();
                    return colB !== '' && colB !== '-';
                })
                .map((item, idx) => ({
                    no: idx + 1,
                    b:  String(item.b).trim(),
                    d:  item.d  ?? '-',
                    f:  item.f  ?? '-',
                    h:  item.h  ?? '-',
                    i:  item.i  ?? '-',
                    m:  item.m  ?? '-',
                    n:  item.n  ?? '-',
                    o:  item.o  ?? '-',
                    y:  item.y  ?? '-',
                    au: item.au ?? '-',
                    av: item.av ?? '-',
                    ax: item.ax ?? '-',
                    az: item.az ?? '-',
                }));
        }

        function populateAzFilterOptions() {
            if (!azFilterLabel || !priorityAzFilter) return;
            azFilterLabel.textContent = `${sheetLabels.az ?? 'Responsibility'}:`;

            if (!activeMode) {
                priorityAzFilter.disabled = true;
                priorityAzFilter.innerHTML = '<option value="">Semua Responsibility</option>';
                selectedAz = '';
                return;
            }

            const rows = getRawModeRows().filter((r) => {
                const matchDistrict = !selectedDistrict || String(r.y ?? '').trim().toUpperCase() === selectedDistrict.toUpperCase();
                const matchOa = !excludeOa || String(r.az ?? '').trim().toUpperCase() !== 'OA';
                return matchDistrict && matchOa;
            });

            const uniqueAz = [...new Set(
                rows
                    .map((r) => String(r.az ?? '').trim())
                    .filter((v) => v !== '')
            )].sort((a, b) => a.localeCompare(b, 'id', { sensitivity: 'base' }));

            priorityAzFilter.disabled = false;
            priorityAzFilter.innerHTML = '<option value="">Semua Responsibility</option>' +
                uniqueAz.map((val) => {
                    const escaped = val.replace(/"/g, '&quot;');
                    return `<option value="${escaped}">${val}</option>`;
                }).join('');

            if (selectedAz && uniqueAz.some((v) => v.toUpperCase() === selectedAz.toUpperCase())) {
                const matched = uniqueAz.find((v) => v.toUpperCase() === selectedAz.toUpperCase());
                selectedAz = matched ?? '';
                priorityAzFilter.value = selectedAz;
            } else {
                selectedAz = '';
                priorityAzFilter.value = '';
            }
        }

        function syncAzFilterWithCurrentRows() {
            populateAzFilterOptions();
        }

        function renderThead() {
            if (!priorityTheadRow) return;
            if (!activeMode) {
                priorityTheadRow.innerHTML = `
                    <th class="px-3 py-2.5 whitespace-nowrap">Informasi</th>
                `;
                return;
            }

            const columns = [
                { key: 'no', label: 'No' },
                { key: 'b',  label: sheetLabels.b  ?? 'B' },
                { key: 'd',  label: sheetLabels.d  ?? 'D' },
                { key: 'f',  label: sheetLabels.f  ?? 'F' },
                { key: 'h',  label: sheetLabels.h  ?? 'H' },
                { key: 'i',  label: sheetLabels.i  ?? 'I' },
                { key: 'm',  label: sheetLabels.m  ?? 'M' },
                { key: 'n',  label: sheetLabels.n  ?? 'N' },
                { key: 'o',  label: sheetLabels.o  ?? 'O' },
                { key: 'y',  label: sheetLabels.y  ?? 'District' },
                { key: 'au', label: sheetLabels.au ?? 'AU' },
                { key: 'av', label: sheetLabels.av ?? 'AV' },
                { key: 'ax', label: sheetLabels.ax ?? 'AX' },
                { key: 'az', label: sheetLabels.az ?? 'AZ' },
            ];

            priorityTheadRow.innerHTML = columns.map((col) => {
                const isSorted = prioritySortKey === col.key;
                const icon = isSorted
                    ? (prioritySortDir === 'asc' ? '▲' : '▼')
                    : '⇅';
                const iconColor = isSorted ? 'text-[#0d6efd]' : 'text-slate-400';

                return `
                    <th
                        data-sort-key="${col.key}"
                        title="Klik untuk urutkan ${col.label}"
                        class="priority-sort-th cursor-pointer select-none px-3 py-2.5 whitespace-nowrap transition hover:bg-slate-100"
                    >
                        <span class="inline-flex items-center gap-1">
                            <span>${col.label}</span>
                            <span class="text-[10px] ${iconColor}">${icon}</span>
                        </span>
                    </th>
                `;
            }).join('');

            priorityTheadRow.querySelectorAll('.priority-sort-th').forEach((th) => {
                th.addEventListener('click', () => {
                    const key = th.dataset.sortKey;
                    if (prioritySortKey === key) {
                        prioritySortDir = prioritySortDir === 'asc' ? 'desc' : 'asc';
                    } else {
                        prioritySortKey = key;
                        prioritySortDir = 'asc';
                    }
                    priorityPage = 1;
                    renderPriorityTable();
                });
            });
        }

        function renderPriorityTable() {
            if (!priorityTbody || !priorityInfo || !priorityPagination || !priorityEntries) return;
            renderThead();

            if (!activeMode) {
                priorityTbody.innerHTML = `
                    <tr>
                        <td class="px-3 py-8 text-center text-sm font-medium text-slate-500">
                            Klik data untuk melihat detail
                        </td>
                    </tr>
                `;
                priorityInfo.textContent = 'Showing 0 to 0 of 0 entries';
                priorityPagination.innerHTML = '';
                resetPriorityBtn?.classList.add('hidden');
                return;
            }

            resetPriorityBtn?.classList.remove('hidden');

            const q = (prioritySearch?.value ?? '').trim().toLowerCase();
            const perPage = parseInt(priorityEntries.value, 10) || 10;
            const rows = getRawModeRows();

            let filtered = rows.filter((r) => {
                const azUpper = String(r.az ?? '').trim().toUpperCase();
                const matchOa = !excludeOa || azUpper !== 'OA';
                const matchAz = !selectedAz || azUpper === selectedAz.toUpperCase();
                const matchDistrict = !selectedDistrict || String(r.y ?? '').trim().toUpperCase() === selectedDistrict.toUpperCase();
                const matchSearch = !q || Object.values(r).some((v) => String(v).toLowerCase().includes(q));
                return matchOa && matchAz && matchDistrict && matchSearch;
            });

            if (prioritySortKey) {
                filtered = [...filtered].sort((a, b) =>
                    compareValues(a[prioritySortKey], b[prioritySortKey], prioritySortDir)
                );
            }

            const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
            if (priorityPage > totalPages) priorityPage = totalPages;

            const start = (priorityPage - 1) * perPage;
            const slice = filtered.slice(start, start + perPage);

            priorityTbody.innerHTML = slice.length
                ? slice.map((r) => `
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-3 py-2 whitespace-nowrap">${r.no}</td>
                        <td class="px-3 py-2 whitespace-nowrap font-medium text-slate-800">${r.b}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.d}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.f}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.h}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.i}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.m}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.n}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.o}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.y}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.au}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.av}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.ax}</td>
                        <td class="px-3 py-2 whitespace-nowrap font-medium text-slate-800">${r.az}</td>
                    </tr>
                `).join('')
                : `<tr><td colspan="14" class="px-3 py-4 text-center text-slate-400">Tidak ada data</td></tr>`;

            const from = filtered.length === 0 ? 0 : start + 1;
            const to = Math.min(start + perPage, filtered.length);
            priorityInfo.textContent = `Showing ${from} to ${to} of ${filtered.length} entries`;

            priorityPagination.innerHTML = '';
            const mkBtn = (label, page, disabled = false, active = false) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.innerHTML = label;
                btn.disabled = disabled;
                btn.className = `min-w-[26px] rounded border px-2 py-1 text-xs ${
                    active
                        ? 'border-[#0d6efd] bg-[#0d6efd] font-semibold text-white'
                        : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 disabled:opacity-40'
                }`;
                btn.addEventListener('click', () => {
                    priorityPage = page;
                    renderPriorityTable();
                });
                return btn;
            };

            priorityPagination.appendChild(mkBtn('&laquo;', 1, priorityPage === 1));
            priorityPagination.appendChild(mkBtn('&lsaquo;', Math.max(1, priorityPage - 1), priorityPage === 1));
            for (let p = 1; p <= Math.min(totalPages, 5); p++) {
                priorityPagination.appendChild(mkBtn(String(p), p, false, p === priorityPage));
            }
            priorityPagination.appendChild(mkBtn('&rsaquo;', Math.min(totalPages, priorityPage + 1), priorityPage === totalPages));
            priorityPagination.appendChild(mkBtn('&raquo;', totalPages, priorityPage === totalPages));
        }

        function openOtherDetailByAz(azLabel = '') {
            activeMode = 'other';
            selectedDistrict = '';
            excludeOa = false;
            prioritySortKey = null;
            prioritySortDir = 'asc';
            priorityPage = 1;
            if (prioritySearch) prioritySearch.value = '';
            if (priorityTitle) {
                priorityTitle.textContent = azLabel
                    ? `Data Lainnya - ${azLabel} ({{ $loker }})`
                    : 'Semua Data Lainnya ({{ $loker }})';
            }

            document.querySelectorAll('.kpi-card').forEach((c) => c.classList.remove('ring-2', 'ring-slate-400'));

            populateAzFilterOptions();

            if (azLabel && priorityAzFilter) {
                const matchedOption = Array.from(priorityAzFilter.options).find(
                    (opt) => opt.value.toUpperCase() === azLabel.toUpperCase()
                );
                selectedAz = matchedOption ? matchedOption.value : '';
                priorityAzFilter.value = selectedAz;
            } else {
                selectedAz = '';
                if (priorityAzFilter) priorityAzFilter.value = '';
            }

            renderPriorityTable();
            document.getElementById('section-priority')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function openOtherDetailByDistrict(districtLabel = '') {
            activeMode = 'other';
            selectedDistrict = String(districtLabel ?? '').trim();
            excludeOa = true;
            prioritySortKey = null;
            prioritySortDir = 'asc';
            priorityPage = 1;
            if (prioritySearch) prioritySearch.value = '';
            if (priorityTitle) {
                priorityTitle.textContent = districtLabel
                    ? `Data Lainnya - ${districtLabel} (Non OA) ({{ $loker }})`
                    : 'Semua Data Lainnya (Non OA) ({{ $loker }})';
            }

            document.querySelectorAll('.kpi-card').forEach((c) => c.classList.remove('ring-2', 'ring-slate-400'));

            syncAzFilterWithCurrentRows();
            renderPriorityTable();
            document.getElementById('section-priority')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        document.querySelectorAll('.kpi-card').forEach((card) => {
            card.addEventListener('click', () => {
                activeMode = card.dataset.cardFilter;
                selectedAz = '';
                selectedDistrict = '';
                excludeOa = false;
                prioritySortKey = null;
                prioritySortDir = 'asc';
                priorityPage = 1;
                if (prioritySearch) prioritySearch.value = '';
                if (priorityTitle) priorityTitle.textContent = card.dataset.cardTitle || 'Data All Order';

                document.querySelectorAll('.kpi-card').forEach((c) => c.classList.remove('ring-2', 'ring-slate-400'));
                card.classList.add('ring-2', 'ring-slate-400');

                populateAzFilterOptions();
                renderPriorityTable();
                document.getElementById('section-priority')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });

        resetPriorityBtn?.addEventListener('click', () => {
            activeMode = null;
            selectedAz = '';
            selectedDistrict = '';
            excludeOa = false;
            prioritySortKey = null;
            prioritySortDir = 'asc';
            priorityPage = 1;
            if (prioritySearch) prioritySearch.value = '';
            if (priorityTitle) priorityTitle.textContent = 'Detail Data';
            document.querySelectorAll('.kpi-card').forEach((c) => c.classList.remove('ring-2', 'ring-slate-400'));
            populateAzFilterOptions();
            renderPriorityTable();
        });

        priorityAzFilter?.addEventListener('change', () => {
            selectedAz = priorityAzFilter.value;
            priorityPage = 1;
            renderPriorityTable();
        });

        prioritySearch?.addEventListener('input', () => { priorityPage = 1; renderPriorityTable(); });
        priorityEntries?.addEventListener('change', () => { priorityPage = 1; renderPriorityTable(); });
        populateAzFilterOptions();
        renderPriorityTable();

        // Chart 1: Sebaran Responsibility (Donut dari sebaran_responsibility Apps Script, tanpa OA & blank)
        const sebaranCanvas = document.getElementById('sebaranDonutChart');
        const sebaranEmptyMsg = document.getElementById('sebaranEmptyMsg');

        if (sebaranCanvas && typeof Chart !== 'undefined') {
            const sebaranLabels = sebaranResponsibility.map((item) => String(item.label ?? '').trim());
            const sebaranCounts = sebaranResponsibility.map((item) => Number(item.count) || 0);

            if (sebaranLabels.length === 0) {
                sebaranCanvas.classList.add('hidden');
                sebaranEmptyMsg?.classList.remove('hidden');
            } else {
                const palette = [
                    '#4f86f7', '#5ec2c6', '#f2b84b', '#f08c4b', '#9c6ade',
                    '#6c9ee8', '#52b788', '#e07a5f', '#8d99ae', '#4ea8de',
                    '#c77dff', '#2ec4b6', '#ff9f1c', '#e71d36', '#3a86ff'
                ];

                new Chart(sebaranCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: sebaranLabels,
                        datasets: [{
                            label: sheetLabels.az ?? 'Responsibility',
                            data: sebaranCounts,
                            backgroundColor: sebaranLabels.map((_, idx) => palette[idx % palette.length]),
                            borderWidth: 1.5,
                            borderColor: '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '58%',
                        onClick: (event, elements) => {
                            if (elements.length > 0) {
                                const index = elements[0].index;
                                const clickedLabel = sebaranLabels[index] || '';
                                openOtherDetailByAz(clickedLabel);
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    boxWidth: 10,
                                    font: { size: 10 }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (ctx) {
                                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                        const val = Number(ctx.raw) || 0;
                                        const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                        return ` ${ctx.label}: ${val} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }

        // Chart 2: Diagram Batang Sebaran Kolom Y / District (sebaran_y, tanpa blank)
        const sebaranYCanvas = document.getElementById('sebaranYBarChart');
        const sebaranYEmptyMsg = document.getElementById('sebaranYEmptyMsg');

        if (sebaranYCanvas && typeof Chart !== 'undefined') {
            const yLabels = sebaranYData.map((item) => String(item.label ?? '').trim());
            const yCounts = sebaranYData.map((item) => Number(item.count) || 0);

            if (yLabels.length === 0) {
                sebaranYCanvas.classList.add('hidden');
                sebaranYEmptyMsg?.classList.remove('hidden');
            } else {
                const barPalette = [
                    '#2589bd', '#4f86f7', '#5ec2c6', '#f2b84b', '#f08c4b',
                    '#9c6ade', '#52b788', '#e07a5f', '#8d99ae', '#4ea8de'
                ];

                new Chart(sebaranYCanvas, {
                    type: 'bar',
                    data: {
                        labels: yLabels,
                        datasets: [{
                            label: sheetLabels.y ?? 'Region',
                            data: yCounts,
                            backgroundColor: yLabels.map((_, idx) => barPalette[idx % barPalette.length]),
                            borderRadius: 4,
                            maxBarThickness: 56,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        onClick: (event, elements) => {
                            if (elements.length > 0) {
                                const index = elements[0].index;
                                const clickedY = yLabels[index] || '';
                                openOtherDetailByDistrict(clickedY);
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0, font: { size: 10 } }
                            },
                            x: {
                                ticks: { font: { size: 10 } }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (ctx) {
                                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                        const val = Number(ctx.raw) || 0;
                                        const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                        return ` ${ctx.label}: ${val} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }

        // Data Tabel 2: New Site On Air (10 data AV = "Closed" terbaru berdasarkan kolom AU, independen dari onClick)
        const rawSiteRows = {{ Illuminate\Support\Js::from($new_site_on_air ?? []) }};
        const siteRows = (Array.isArray(rawSiteRows) ? rawSiteRows : []).slice(0, 10);

        function parseSiteDate(val) {
            const str = String(val ?? '').trim();
            if (!str || str === '-') return null;

            const monthMap = {
                jan: 0, january: 0,
                feb: 1, february: 1,
                mar: 2, march: 2,
                apr: 3, april: 3,
                may: 4, mei: 4,
                jun: 5, june: 5,
                jul: 6, july: 6,
                aug: 7, august: 7, agu: 7, agustus: 7,
                sep: 8, sept: 8, september: 8,
                oct: 9, october: 9, okt: 9, oktober: 9,
                nov: 10, november: 10,
                dec: 11, december: 11, des: 11, desember: 11,
            };

            // Format seperti "9-Dec-2026", "10-Dec-2026", "11-Mar-2206", atau "9 Dec 2026"
            const dmyName = str.match(/^(\d{1,2})[\s\/\-]([A-Za-z]+)[\s\/\-](\d{2,4})(?:\s+.*)?$/);
            if (dmyName) {
                const day = parseInt(dmyName[1], 10);
                const monthIdx = monthMap[dmyName[2].toLowerCase()];
                let year = parseInt(dmyName[3], 10);
                if (year < 100) year += 2000;
                // Koreksi otomatis jika tahun di sheet salah ketik menjadi 2206
                if (year === 2206) year = 2026;

                if (monthIdx !== undefined) {
                    const dt = new Date(year, monthIdx, day);
                    return isNaN(dt.getTime()) ? null : dt.getTime();
                }
            }

            // Format numerik dd/mm/yyyy atau dd-mm-yyyy
            const dmyNum = str.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})(?:\s+.*)?$/);
            if (dmyNum) {
                const day = parseInt(dmyNum[1], 10);
                const monthIdx = parseInt(dmyNum[2], 10) - 1;
                let year = parseInt(dmyNum[3], 10);
                if (year < 100) year += 2000;
                if (year === 2206) year = 2026;

                const dt = new Date(year, monthIdx, day);
                return isNaN(dt.getTime()) ? null : dt.getTime();
            }

            const ts = Date.parse(str);
            return isNaN(ts) ? null : ts;
        }

        function compareSiteValues(aRow, bRow, key, dir = 'asc') {
            if (key === 'tanggal') {
                const tsA = parseSiteDate(aRow.tanggal);
                const tsB = parseSiteDate(bRow.tanggal);
                if (tsA === null && tsB === null) return 0;
                if (tsA === null) return 1;
                if (tsB === null) return -1;
                return dir === 'asc' ? tsA - tsB : tsB - tsA;
            }
            return compareValues(aRow[key], bRow[key], dir);
        }

        let sitePage = 1;
        let siteSortKey = null;
        let siteSortDir = 'asc';

        const siteTbody = document.getElementById('site-tbody');
        const siteSearch = document.getElementById('site-search');
        const siteEntries = document.getElementById('site-entries');
        const siteInfo = document.getElementById('site-info');
        const sitePagination = document.getElementById('site-pagination');

        function updateSiteSortIndicators() {
            document.querySelectorAll('.site-sort-th').forEach((th) => {
                const indicator = th.querySelector('.sort-indicator');
                if (!indicator) return;
                if (th.dataset.sortKey === siteSortKey) {
                    indicator.textContent = siteSortDir === 'asc' ? '▲' : '▼';
                    indicator.className = 'sort-indicator ml-1 text-[10px] text-[#0d6efd]';
                } else {
                    indicator.textContent = '⇅';
                    indicator.className = 'sort-indicator ml-1 text-[10px] text-slate-400';
                }
            });
        }

        document.querySelectorAll('.site-sort-th').forEach((th) => {
            th.addEventListener('click', () => {
                const key = th.dataset.sortKey;
                if (siteSortKey === key) {
                    siteSortDir = siteSortDir === 'asc' ? 'desc' : 'asc';
                } else {
                    siteSortKey = key;
                    siteSortDir = 'asc';
                }
                sitePage = 1;
                renderSiteTable();
            });
        });

        function renderSiteTable() {
            if (!siteTbody || !siteInfo || !sitePagination || !siteEntries) return;
            updateSiteSortIndicators();
            const q = (siteSearch?.value ?? '').trim().toLowerCase();
            const perPage = parseInt(siteEntries.value, 10) || 10;
            let filtered = siteRows.filter((r) =>
                Object.values(r).some((v) => String(v).toLowerCase().includes(q))
            );

            if (siteSortKey) {
                filtered = [...filtered].sort((a, b) =>
                    compareSiteValues(a, b, siteSortKey, siteSortDir)
                );
            }

            const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
            if (sitePage > totalPages) sitePage = totalPages;

            const start = (sitePage - 1) * perPage;
            const slice = filtered.slice(start, start + perPage);

            siteTbody.innerHTML = slice.length
                ? slice.map((r) => `
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-3 py-2 whitespace-nowrap">${r.tanggal}</td>
                        <td class="px-3 py-2 font-medium text-slate-800">${r.siteId}</td>
                        <td class="px-3 py-2 whitespace-nowrap">${r.nim}</td>
                        <td class="px-3 py-2">${r.siteName}</td>
                        <td class="px-3 py-2">${r.program}</td>
                    </tr>
                `).join('')
                : `<tr><td colspan="5" class="px-3 py-4 text-center text-slate-400">Tidak ada data</td></tr>`;

            const from = filtered.length === 0 ? 0 : start + 1;
            const to = Math.min(start + perPage, filtered.length);
            siteInfo.textContent = `Showing ${from} to ${to} of ${filtered.length} entries`;

            sitePagination.innerHTML = '';
            for (let p = 1; p <= totalPages; p++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = String(p);
                btn.className = `min-w-[26px] rounded border px-2 py-1 text-xs ${
                    p === sitePage
                        ? 'border-[#0d6efd] bg-[#0d6efd] font-semibold text-white'
                        : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'
                }`;
                btn.addEventListener('click', () => {
                    sitePage = p;
                    renderSiteTable();
                });
                sitePagination.appendChild(btn);
            }
        }

        siteSearch?.addEventListener('input', () => { sitePage = 1; renderSiteTable(); });
        siteEntries?.addEventListener('change', () => { sitePage = 1; renderSiteTable(); });
        renderSiteTable();
    </script>
</body>
</html>
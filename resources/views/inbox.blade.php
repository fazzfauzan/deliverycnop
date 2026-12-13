<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ServOps - Inbox Task</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
    </style>
</head>
@php
    $sheetUser = $user ?? session('sheet_user', []);
    $displayName = strtoupper($sheetUser['name'] ?? ($sheetUser['username'] ?? 'FAZZ FAUZAN RAZZAQ'));
    $subunit = strtoupper(trim((string) ($sheetUser['subunit'] ?? 'MBB')));
    $loker = strtoupper(trim((string) ($sheetUser['loker'] ?? 'MSOAREA2')));
    $labels = $column_labels ?? [];

    $isSoArea = (bool) ($is_so_area ?? ($subunit === 'SO' && $loker === 'AREA'));

    $soAreaCols = $so_area_columns ?? [
        'b', 'c', 'd', 'f', 'g', 'h', 'i', 'k', 'l', 'm', 'n', 'o',
        'x', 'y', 'z', 'aa', 'ab', 'ac', 'ad', 'ae', 'af', 'ag', 'ah',
        'ai', 'aj', 'ak', 'al', 'am', 'ao', 'ap', 'au', 'av', 'aw', 'ax',
        'bk', 'bl', 'bm', 'bn', 'bo', 'bp', 'bq', 'br', 'bs', 'bt', 'bu', 'bv',
    ];

    $blockedUpdateCols = ['ao', 'ap', 'bk', 'bs', 'bt'];

    $soAreaEditableCols = array_values(array_diff(
        $so_area_editable_cols ?? [
            'x', 'aa', 'ab', 'ac', 'ad', 'ae', 'af', 'ag', 'ah', 'ai', 'aj',
            'ak', 'al', 'am', 'au', 'aw',
            'bl', 'bm', 'bn', 'bo', 'bp', 'bq', 'br', 'bu', 'bv',
        ],
        $blockedUpdateCols
    ));

    $oltTypeOptions = [
        'MA5694',
        'F939',
        'F839',
        'F929',
        'F829',
        'AN5161',
        'AN5261',
    ];

    $soAreaSelectOptions = [
        'aa' => [
            '10. L0 - Ready',
            '11. L1 - Ready',
            '12. L2 - Ready',
            '13. L3 - OA Confirmation',
            '14. On Air',
            '14. On Air (Tag)',
        ],
        'ah' => $oltTypeOptions,
        'aj' => [
            'N+1',
            'N+2',
            'N+3',
            'N+4',
        ],
        'ak' => [
            'OK',
            'NOK',
        ],
        'al' => [
            'Fajar',
            'Feti',
            'Hanif',
            'Reji',
            'Renna',
            'Sinta',
            'Sukron',
        ],
        'aw' => [
            'Need QE/Repair',
            'High Comcase Site',
            'Need JT',
            'Material Accesories',
            'Others',
            'Switch 1GE',
            'Switch 10GE 24 Port',
            'ONT 1GE',
            'High Comcase Transport',
            'Wait Site RFI',
        ],
        'bl' => [
            'ONT',
            'Direct Metro',
            'GPON P2P',
            'L2Switch',
            'FO TSEL',
            'Radio',
            'Radio TSEL',
        ],
        'bm' => [
            'Yes',
            'No',
        ],
        'bn' => $oltTypeOptions,
        'bo' => [
            'GPON',
            'XGSPON',
        ],
        'bp' => [
            '1G',
            '10G',
            '>10g',
        ],
        'bq' => [
            '1G',
            '10G',
        ],
        'br' => [
            '1G',
            '10G',
        ],
    ];

    $getHeaderLabel = function (string $colKey, string $fallback = '') use ($labels): string {
        $val = trim((string) ($labels[$colKey] ?? ''));
        if ($val !== '') {
            return $val;
        }
        return $fallback !== '' ? $fallback : strtoupper($colKey);
    };

    $allLabelMap = $labels;
    foreach (array_merge($soAreaCols, $soAreaEditableCols, ['av', 'ax', 'd', 'az', 'f', 'y', 'h', 'n', 'o']) as $k) {
        if (!isset($allLabelMap[$k]) || trim((string) $allLabelMap[$k]) === '') {
            $allLabelMap[$k] = strtoupper($k);
        }
    }
    $allLabelMap['status_av'] = $getHeaderLabel('av', 'Status (AV)');
    $allLabelMap['catatan'] = $getHeaderLabel('ax', 'Catatan / Kendala (AX)');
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
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-md px-3 py-2 text-slate-300 hover:bg-white/5 hover:text-white transition">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('inbox') }}" class="flex items-center gap-2.5 rounded-md bg-[#0d6efd] px-3 py-2 font-medium text-white shadow-xs">
                    <svg class="h-4 w-4 shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Inbox Task</span>
                </a>

                <a href="{{ route('dashboard') }}#section-charts" class="flex items-center gap-2.5 rounded-md px-3 py-2 text-slate-300 hover:bg-white/5 hover:text-white transition">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Report</span>
                </a>

                <a href="{{ route('dashboard') }}#section-sites" class="flex items-center gap-2.5 rounded-md px-3 py-2 text-slate-300 hover:bg-white/5 hover:text-white transition">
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

                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">
                            {{ strtoupper(substr($displayName, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <div class="text-[11px] font-bold tracking-wide text-slate-800">{{ $displayName }}</div>
                            <div class="text-[10px] font-medium uppercase tracking-wider text-slate-400">
                                {{ $subunit }} · {{ $loker }}
                            </div>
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

            {{-- Body Inbox Task --}}
            <main class="flex-1 space-y-4 p-4 sm:p-6">
                {{-- Header Halaman & Tombol Refresh --}}
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold tracking-tight text-slate-900">Inbox Task</h2>
                        <p class="text-xs text-slate-500">Kelola seluruh task yang masuk ke tim ServOps</p>
                    </div>

                    <button
                        id="btn-refresh-inbox"
                        type="button"
                        class="inline-flex items-center gap-1.5 rounded bg-[#0d6efd] px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-blue-600"
                    >
                        <svg id="refresh-icon" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Refresh</span>
                    </button>
                </div>

                {{-- Bar Filter --}}
                <section class="rounded-lg border border-slate-200/80 bg-white p-4 shadow-xs">
                    <form id="inbox-filter-form" class="grid grid-cols-1 gap-3 md:grid-cols-12 md:items-end">
                        {{-- Search --}}
                        <div class="md:col-span-4">
                            <label for="inbox-search" class="mb-1 block text-xs font-semibold text-slate-700">Search</label>
                            <div class="flex">
                                <div class="relative flex-1">
                                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                                        </svg>
                                    </span>
                                    <input
                                        id="inbox-search"
                                        type="text"
                                        placeholder="Cari ID Task atau Customer"
                                        class="w-full rounded-l border border-slate-300 py-1.5 pl-8 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-[#0d6efd] focus:outline-none"
                                    >
                                </div>
                                <button
                                    id="btn-search-inbox"
                                    type="submit"
                                    class="rounded-r bg-[#0d6efd] px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-600"
                                >
                                    Cari
                                </button>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="md:col-span-2">
                            <label for="filter-status" class="mb-1 block text-xs font-semibold text-slate-700">{{ $getHeaderLabel('av', 'Status') }}</label>
                            <select
                                id="filter-status"
                                class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-[#0d6efd] focus:outline-none"
                            >
                                <option value="">Semua Status</option>
                                <option value="Open">Open</option>
                                <option value="Issue">Issue</option>
                                <option value="Confirmation">Confirmation</option>
                                <option value="Closed">Closed</option>
                            </select>
                        </div>

                        {{-- Tipe --}}
                        <div class="md:col-span-2">
                            <label for="filter-tipe" class="mb-1 block text-xs font-semibold text-slate-700">{{ $getHeaderLabel('az', 'Tipe') }}</label>
                            <select
                                id="filter-tipe"
                                class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-[#0d6efd] focus:outline-none"
                            >
                                <option value="">Semua Tipe</option>
                                <option value="TA FFM">TA FFM</option>
                                <option value="SQUAT">SQUAT</option>
                                <option value="MBB/SO">MBB/SO</option>
                                <option value="SO">SO</option>
                            </select>
                        </div>

                        {{-- Milestone --}}
                        <div class="md:col-span-2">
                            <label for="filter-milestone" class="mb-1 block text-xs font-semibold text-slate-700">{{ $getHeaderLabel('o', 'Milestone') }}</label>
                            <select
                                id="filter-milestone"
                                class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-[#0d6efd] focus:outline-none"
                            >
                                <option value="">Semua Prioritas</option>
                                <option value="03. L0 - Survey">03. L0 - Survey</option>
                                <option value="0. Issue - Site BTS">0. Issue - Site BTS</option>
                                <option value="14. On Air">14. On Air</option>
                            </select>
                        </div>

                        {{-- SOW Order + Tombol Filter --}}
                        <div class="md:col-span-2 flex items-end gap-2">
                            <div class="flex-1">
                                <label for="filter-sow" class="mb-1 block text-xs font-semibold text-slate-700">{{ $getHeaderLabel('h', 'SOW Order') }}</label>
                                <select
                                    id="filter-sow"
                                    class="w-full rounded border border-slate-300 bg-white px-2 py-1.5 text-xs text-slate-700 focus:border-[#0d6efd] focus:outline-none"
                                >
                                    <option value="">Semua</option>
                                    <option value="New Link">New Link</option>
                                    <option value="Event">Event</option>
                                    <option value="Upgrade">Upgrade</option>
                                    <option value="Fronthaul">Fronthaul</option>
                                    <option value="Percepatan">Percepatan</option>
                                </select>
                            </div>
                            <button
                                id="btn-apply-filter"
                                type="submit"
                                class="inline-flex shrink-0 items-center gap-1 rounded bg-[#0d6efd] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-600"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                </svg>
                                <span>Filter</span>
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Tabel Daftar Task --}}
                <section class="rounded-lg border border-slate-200/80 bg-white p-4 sm:p-5 shadow-xs">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Daftar Task</h3>
                            <p class="text-xs text-slate-400">Menampilkan seluruh task yang tersedia</p>
                        </div>

                        <button
                            id="btn-create-task"
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded bg-[#0d6efd] px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-blue-600"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <span>+ buat taks baru</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left text-xs">
                            <thead>
                                <tr class="border-y border-slate-200 bg-slate-50/70 font-semibold text-slate-700">
                                    <th class="px-3 py-2.5 whitespace-nowrap">{{ $getHeaderLabel('d', 'D') }}</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap">{{ $getHeaderLabel('az', 'AZ') }}</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap text-center">{{ $getHeaderLabel('f', 'F') }}</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap text-center">{{ $getHeaderLabel('y', 'Y') }}</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap text-center">{{ $getHeaderLabel('h', 'H') }}</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap text-center">{{ $getHeaderLabel('n', 'N') }}</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap text-center">{{ $getHeaderLabel('o', 'O') }}</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap text-center">{{ $getHeaderLabel('av', 'AV') }}</th>
                                    <th class="px-3 py-2.5 whitespace-nowrap text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="inbox-tbody" class="divide-y divide-slate-100 text-slate-700"></tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                        <div id="inbox-info">Menampilkan 1-10 dari 0 data</div>
                        <div id="inbox-pagination" class="flex items-center gap-1"></div>
                    </div>
                </section>

                {{-- Panel Detail Task & Update Task --}}
                <section id="section-detail-task" class="rounded-lg border border-slate-200/80 bg-white p-4 sm:p-5 shadow-xs">
                    <h3 class="mb-4 text-sm font-bold text-slate-900">Detail Task</h3>

                    @if ($isSoArea)
                        {{-- MODE KHUSUS LOGIN: SUBUNIT = SO & LOKER = AREA --}}
                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                            {{-- Kolom Kiri: Detail Task SO AREA --}}
                            <div>
                                <div class="mb-2.5 flex items-center justify-between">
                                    <h4 class="text-xs font-semibold text-slate-800">Informasi Task (SO AREA)</h4>
                                    <span class="rounded bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-blue-700">
                                        SO · AREA
                                    </span>
                                </div>
                                <div class="grid max-h-[540px] grid-cols-[175px_1fr] gap-y-2 overflow-y-auto rounded border border-slate-100 bg-slate-50/40 p-3 text-xs">
                                    @foreach ($soAreaCols as $colKey)
                                        <span class="text-slate-500">{{ $getHeaderLabel($colKey) }}</span>
                                        <span id="so-detail-{{ $colKey }}" class="font-medium text-slate-800 break-words">-</span>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Kolom Kanan: Update Status (AV), Catatan Kendala (AX), dan Inputan Edit SO AREA --}}
                            <form id="so-area-update-form" class="space-y-3 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="font-semibold text-slate-800">Update Data Task (SO AREA)</h4>
                                    <span id="so-selected-badge" class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-500">
                                        Belum ada task dipilih
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="so-update-status-av" class="mb-1 block font-medium text-slate-700">
                                            Update Status ({{ $getHeaderLabel('av', 'AV') }})
                                        </label>
                                        <select
                                            id="so-update-status-av"
                                            name="status_av"
                                            class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-[#0d6efd] focus:outline-none"
                                        >
                                            <option value="Open">Open</option>
                                            <option value="Issue">Issue</option>
                                            <option value="Confirmation">Confirmation</option>
                                            <option value="Closed">Closed</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="so-history-detail-ax" class="mb-1 block font-medium text-slate-700">
                                            History Detail ({{ $getHeaderLabel('ax', 'AX') }})
                                        </label>
                                        <textarea
                                            id="so-history-detail-ax"
                                            rows="2"
                                            readonly
                                            placeholder="Belum ada history pada task ini"
                                            class="w-full cursor-default rounded border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-700 focus:outline-none"
                                        ></textarea>
                                    </div>
                                </div>

                                <div>
                                    <label for="so-update-catatan-ax" class="mb-1 block font-medium text-slate-700">
                                        Catatan / Kendala ({{ $getHeaderLabel('ax', 'AX') }})
                                    </label>
                                    <textarea
                                        id="so-update-catatan-ax"
                                        name="catatan"
                                        rows="2"
                                        placeholder="Tuliskan catatan atau kendala task (opsional)..."
                                        class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-[#0d6efd] focus:outline-none"
                                    ></textarea>
                                </div>

                                <div class="grid max-h-[300px] grid-cols-1 gap-2.5 overflow-y-auto pr-1 sm:grid-cols-2">
                                    @foreach ($soAreaEditableCols as $editKey)
                                        @php
                                            $fieldLabel = $getHeaderLabel($editKey);
                                        @endphp
                                        <div>
                                            <label for="so-edit-{{ $editKey }}" class="mb-1 block font-medium text-slate-700">
                                                {{ $fieldLabel }}
                                            </label>
                                            @if (isset($soAreaSelectOptions[$editKey]))
                                                <select
                                                    id="so-edit-{{ $editKey }}"
                                                    name="{{ $editKey }}"
                                                    class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-[#0d6efd] focus:outline-none"
                                                >
                                                    <option value="">-- Pilih {{ $fieldLabel }} --</option>
                                                    @foreach ($soAreaSelectOptions[$editKey] as $opt)
                                                        <option value="{{ $opt }}">{{ $opt }}</option>
                                                    @endforeach
                                                </select>
                                            @elseif ($editKey === 'au')
                                                <input
                                                    id="so-edit-au"
                                                    name="au"
                                                    type="date"
                                                    class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-[#0d6efd] focus:outline-none"
                                                >
                                            @else
                                                <input
                                                    id="so-edit-{{ $editKey }}"
                                                    name="{{ $editKey }}"
                                                    type="text"
                                                    placeholder="Isi {{ $fieldLabel }}..."
                                                    class="w-full rounded border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:border-[#0d6efd] focus:outline-none"
                                                >
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <div class="flex items-center gap-2 pt-1">
                                    <button
                                        type="submit"
                                        class="rounded bg-[#0d6efd] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-600"
                                    >
                                        Simpan Perubahan
                                    </button>
                                    <span id="so-update-feedback" class="text-[11px] font-medium text-emerald-600"></span>
                                </div>
                            </form>
                        </div>
                    @else
                        {{-- MODE STANDAR (SELAIN SO & AREA) --}}
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            {{-- Kolom Kiri: Informasi Task --}}
                            <div class="grid grid-cols-[150px_1fr] gap-y-2 text-xs">
                                <span class="text-slate-500">{{ $getHeaderLabel('d', 'ID Task') }}</span>
                                <span id="detail-id-task" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('b', 'Uniq ID') }}</span>
                                <span id="detail-col-b" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('f', 'Site Name') }}</span>
                                <span id="detail-site-name" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('c', 'Order Date') }}</span>
                                <span id="detail-col-c" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('az', 'Mitra') }}</span>
                                <span id="detail-mitra" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('x', 'STO') }}</span>
                                <span id="detail-col-x" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('y', 'District') }}</span>
                                <span id="detail-regional" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('z', 'Region') }}</span>
                                <span id="detail-col-z" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('h', 'SOW Order') }}</span>
                                <span id="detail-sow-order" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('o', 'Milestone') }}</span>
                                <span id="detail-milestone" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('k', 'Lat') }}</span>
                                <span id="detail-col-k" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('l', 'Long') }}</span>
                                <span id="detail-col-l" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('m', 'BW Order') }}</span>
                                <span id="detail-col-m" class="font-medium text-slate-800">-</span>

                                <span class="text-slate-500">{{ $getHeaderLabel('aw', 'Support Needed') }}</span>
                                <span id="detail-col-aw" class="font-medium text-slate-800">-</span>
                            </div>

                            {{-- Kolom Kanan: Update Task --}}
                            <form id="update-task-form" class="space-y-3 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="font-semibold text-slate-800">Update Task</h4>
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-500">
                                        Status update by SO
                                    </span>
                                </div>

                                <div>
                                    <label for="update-status" class="mb-1 block font-medium text-slate-700">Update Status</label>
                                    <select
                                        id="update-status"
                                        disabled
                                        class="w-full cursor-not-allowed rounded border border-slate-300 bg-slate-100 px-3 py-1.5 text-xs text-slate-500 focus:border-[#0d6efd] focus:outline-none"
                                    >
                                        <option value="Open">Open</option>
                                        <option value="Issue">Issue</option>
                                        <option value="Confirmation">Confirmation</option>
                                        <option value="Closed">Closed</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="history-detail-ax" class="mb-1 block font-medium text-slate-700">History Detail</label>
                                    <textarea
                                        id="history-detail-ax"
                                        rows="4"
                                        readonly
                                        placeholder="Belum ada history pada task ini"
                                        class="w-full cursor-default rounded border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700 focus:outline-none"
                                    ></textarea>
                                </div>

                                <div>
                                    <label for="update-catatan" class="mb-1 block font-medium text-slate-700">Catatan / Kendala</label>
                                    <textarea
                                        id="update-catatan"
                                        rows="3"
                                        placeholder="Tuliskan catatan atau kendala task..."
                                        class="w-full rounded border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-[#0d6efd] focus:outline-none"
                                    ></textarea>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button
                                        type="submit"
                                        class="rounded bg-[#0d6efd] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-600"
                                    >
                                        Simpan Perubahan
                                    </button>
                                    <span id="update-feedback" class="text-[11px] font-medium text-emerald-600"></span>
                                </div>
                            </form>
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>

    {{-- Modal Notifikasi Berhasil / Gagal / Partial Update --}}
    <div
        id="update-notif-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]"
        role="dialog"
        aria-modal="true"
        aria-labelledby="notif-modal-title"
    >
        <div class="w-full max-w-md overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div class="flex items-center gap-3">
                    <div id="notif-modal-icon" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <h4 id="notif-modal-title" class="text-sm font-bold text-slate-900">Berhasil</h4>
                        <p id="notif-modal-subtitle" class="text-[11px] text-slate-500">Status penyimpanan data task</p>
                    </div>
                </div>
                <button
                    id="notif-modal-close-x"
                    type="button"
                    class="rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600"
                    aria-label="Tutup modal"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-3 px-5 py-4 text-xs text-slate-700">
                <p id="notif-modal-message" class="leading-relaxed"></p>

                <div id="notif-failed-box" class="hidden rounded-lg border border-red-200 bg-red-50/80 p-3">
                    <div class="mb-1.5 font-semibold text-red-700">Column / data yang gagal terupdate:</div>
                    <ul id="notif-failed-list" class="list-disc space-y-1 pl-4 text-red-700"></ul>
                </div>

                <div id="notif-success-box" class="hidden rounded-lg border border-emerald-200 bg-emerald-50/70 p-3">
                    <div class="mb-1 font-semibold text-emerald-800">Column / data yang berhasil terupdate:</div>
                    <div id="notif-success-tags" class="flex flex-wrap gap-1.5"></div>
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50/70 px-5 py-3">
                <button
                    id="notif-modal-ok"
                    type="button"
                    class="rounded-md bg-[#0d6efd] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-600"
                >
                    OK
                </button>
            </div>
        </div>
    </div>

    <script>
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

        const rawTasks = {{ Illuminate\Support\Js::from($tasks ?? []) }};
        const totalExternalCount = {{ (int) ($total_count ?? 0) }};
        const isSoArea = {{ Illuminate\Support\Js::from($isSoArea) }};
        const soAreaCols = {{ Illuminate\Support\Js::from($soAreaCols) }};
        const soAreaEditableCols = {{ Illuminate\Support\Js::from($soAreaEditableCols) }};
        const soAreaSelectKeys = {{ Illuminate\Support\Js::from(array_keys($soAreaSelectOptions)) }};
        const columnLabelsMap = {{ Illuminate\Support\Js::from($allLabelMap) }};

        let tasks = Array.isArray(rawTasks) ? [...rawTasks] : [];

        const perPage = 10;
        let currentPage = 1;
        let selectedTask = null;
        let selectedTaskId = null;

        let activeSearch = '';
        let activeStatus = '';
        let activeTipe = '';
        let activeMilestone = '';
        let activeSow = '';

        const tbody = document.getElementById('inbox-tbody');
        const infoEl = document.getElementById('inbox-info');
        const paginationEl = document.getElementById('inbox-pagination');

        // --- Helper Modal Notifikasi ---
        const notifModal = document.getElementById('update-notif-modal');
        const notifIcon = document.getElementById('notif-modal-icon');
        const notifTitle = document.getElementById('notif-modal-title');
        const notifSubtitle = document.getElementById('notif-modal-subtitle');
        const notifMessage = document.getElementById('notif-modal-message');
        const notifFailedBox = document.getElementById('notif-failed-box');
        const notifFailedList = document.getElementById('notif-failed-list');
        const notifSuccessBox = document.getElementById('notif-success-box');
        const notifSuccessTags = document.getElementById('notif-success-tags');

        function openUpdateModal({ variant = 'success', title, subtitle, message, failedItems = [], successItems = [] }) {
            notifTitle.textContent = title || (variant === 'success' ? 'Berhasil' : 'Gagal Update');
            notifSubtitle.textContent = subtitle || 'Informasi penyimpanan data ke Google Sheet';
            notifMessage.textContent = message || '';

            if (variant === 'success') {
                notifIcon.className = 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-600';
                notifIcon.innerHTML = `<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>`;
            } else if (variant === 'partial') {
                notifIcon.className = 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-600';
                notifIcon.innerHTML = `<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" /></svg>`;
            } else {
                notifIcon.className = 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600';
                notifIcon.innerHTML = `<svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>`;
            }

            if (Array.isArray(failedItems) && failedItems.length > 0) {
                notifFailedBox.classList.remove('hidden');
                notifFailedList.innerHTML = failedItems
                    .map((item) => `<li><span class="font-semibold">${escapeHtml(item.label)}</span>${item.reason ? ` — <span>${escapeHtml(item.reason)}</span>` : ''}</li>`)
                    .join('');
            } else {
                notifFailedBox.classList.add('hidden');
                notifFailedList.innerHTML = '';
            }

            if (Array.isArray(successItems) && successItems.length > 0) {
                notifSuccessBox.classList.remove('hidden');
                notifSuccessTags.innerHTML = successItems
                    .map((lbl) => `<span class="rounded bg-emerald-100 px-2 py-0.5 text-[11px] font-medium text-emerald-800">${escapeHtml(lbl)}</span>`)
                    .join('');
            } else {
                notifSuccessBox.classList.add('hidden');
                notifSuccessTags.innerHTML = '';
            }

            notifModal.classList.remove('hidden');
            notifModal.classList.add('flex');
        }

        function closeUpdateModal() {
            notifModal.classList.add('hidden');
            notifModal.classList.remove('flex');
        }

        document.getElementById('notif-modal-close-x')?.addEventListener('click', closeUpdateModal);
        document.getElementById('notif-modal-ok')?.addEventListener('click', closeUpdateModal);
        notifModal?.addEventListener('click', (e) => {
            if (e.target === notifModal) closeUpdateModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !notifModal.classList.contains('hidden')) {
                closeUpdateModal();
            }
        });

        function escapeHtml(val) {
            return String(val ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function getFieldDisplayName(key) {
            const cleanKey = String(key ?? '').trim().toLowerCase();
            if (cleanKey === 'status_av') {
                return columnLabelsMap['status_av'] || columnLabelsMap['av'] || 'Status (AV)';
            }
            if (cleanKey === 'catatan') {
                return columnLabelsMap['catatan'] || columnLabelsMap['ax'] || 'Catatan / Kendala (AX)';
            }
            const lbl = columnLabelsMap[cleanKey];
            if (lbl && lbl.toLowerCase() !== cleanKey) {
                return `${lbl} (${cleanKey.toUpperCase()})`;
            }
            return (lbl || cleanKey).toUpperCase();
        }

        function normalizeComparable(val) {
            const s = String(val ?? '').trim();
            return s === '-' ? '' : s;
        }

        function toDateInputValue(rawVal) {
            const str = String(rawVal ?? '').trim();
            if (!str || str === '-') return '';

            if (/^\d{4}-\d{2}-\d{2}$/.test(str)) {
                return str;
            }

            const dmyMatch = str.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})(?:\s+.*)?$/);
            if (dmyMatch) {
                const day = String(dmyMatch[1]).padStart(2, '0');
                const month = String(dmyMatch[2]).padStart(2, '0');
                const year = dmyMatch[3];
                return `${year}-${month}-${day}`;
            }

            const parsed = new Date(str);
            if (!isNaN(parsed.getTime())) {
                const year = parsed.getFullYear();
                const month = String(parsed.getMonth() + 1).padStart(2, '0');
                const day = String(parsed.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            return '';
        }

        function fromDateInputValue(isoDate) {
            const str = String(isoDate ?? '').trim();
            if (!str) return '';

            const match = str.match(/^(\d{4})-(\d{2})-(\d{2})$/);
            if (match) {
                return `${match[2]}/${match[3]}/${match[1]}`;
            }

            return str;
        }

        function getFilteredTasks() {
            return tasks.filter((row) => {
                const q = activeSearch.trim().toLowerCase();
                const matchSearch = !q || [
                    row.id_task,
                    row.mitra,
                    row.site_name,
                    row.regional,
                    row.sow_order,
                    row.milestone,
                    row.status,
                    row.col_ax,
                ].some((v) => String(v ?? '').toLowerCase().includes(q));

                const matchStatus = !activeStatus || String(row.status ?? '').toLowerCase() === activeStatus.toLowerCase();
                const matchTipe = !activeTipe || String(row.mitra ?? '').toLowerCase() === activeTipe.toLowerCase();
                const matchMilestone = !activeMilestone || String(row.milestone ?? '').toLowerCase() === activeMilestone.toLowerCase();
                const matchSow = !activeSow || String(row.sow_order ?? '').toLowerCase() === activeSow.toLowerCase();

                return matchSearch && matchStatus && matchTipe && matchMilestone && matchSow;
            });
        }

        function populateSoAreaDetail(task, keepFeedback = false) {
            if (!isSoArea) return;

            soAreaCols.forEach((colKey) => {
                const el = document.getElementById(`so-detail-${colKey}`);
                if (el) {
                    el.textContent = task?.[`col_${colKey}`] ?? '-';
                }
            });

            soAreaEditableCols.forEach((editKey) => {
                const input = document.getElementById(`so-edit-${editKey}`);
                if (!input) return;

                const val = String(task?.[`col_${editKey}`] ?? '').trim();
                const cleanVal = (val !== '' && val !== '-') ? val : '';

                if (editKey === 'au') {
                    input.value = toDateInputValue(cleanVal);
                } else if (soAreaSelectKeys.includes(editKey)) {
                    const matchOpt = Array.from(input.options).find(
                        (o) => o.value.toLowerCase() === cleanVal.toLowerCase()
                    );
                    input.value = matchOpt ? matchOpt.value : '';
                } else {
                    input.value = cleanVal;
                }
            });

            const statusAvSelect = document.getElementById('so-update-status-av');
            if (statusAvSelect && task?.status) {
                const matchOpt = Array.from(statusAvSelect.options).find(
                    (o) => o.value.toLowerCase() === String(task.status).toLowerCase()
                );
                statusAvSelect.value = matchOpt ? matchOpt.value : 'Open';
            }

            const historyAxEl = document.getElementById('so-history-detail-ax');
            if (historyAxEl) {
                const rawAx = String(task?.col_ax ?? '').trim();
                historyAxEl.value = (rawAx !== '' && rawAx !== '-') ? rawAx : '';
            }

            const catatanAxInput = document.getElementById('so-update-catatan-ax');
            if (catatanAxInput) {
                catatanAxInput.value = '';
            }

            const badge = document.getElementById('so-selected-badge');
            if (badge) {
                badge.textContent = task ? `ID: ${task.id_task || task.col_b || '-'}` : 'Belum ada task dipilih';
            }

            if (!keepFeedback) {
                const fb = document.getElementById('so-update-feedback');
                if (fb) fb.textContent = '';
            }
        }

        function renderDetailTask(task) {
            selectedTask = task || null;
            selectedTaskId = task ? task.id_task : null;

            if (isSoArea) {
                populateSoAreaDetail(task, false);
                return;
            }

            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val || '-';
            };

            setText('detail-id-task',   task?.id_task);
            setText('detail-site-name', task?.site_name);
            setText('detail-mitra',     task?.mitra);
            setText('detail-regional',  task?.regional);
            setText('detail-sow-order', task?.sow_order);
            setText('detail-milestone', task?.milestone);
            setText('detail-col-b',     task?.col_b);
            setText('detail-col-c',     task?.col_c);
            setText('detail-col-k',     task?.col_k);
            setText('detail-col-l',     task?.col_l);
            setText('detail-col-m',     task?.col_m);
            setText('detail-col-x',     task?.col_x);
            setText('detail-col-z',     task?.col_z);
            setText('detail-col-aw',    task?.col_aw);

            const historyAxEl = document.getElementById('history-detail-ax');
            if (historyAxEl) {
                const rawAx = String(task?.col_ax ?? '').trim();
                historyAxEl.value = (rawAx !== '' && rawAx !== '-') ? rawAx : '';
            }

            const statusSelect = document.getElementById('update-status');
            const catatanInput = document.getElementById('update-catatan');
            if (statusSelect && task?.status) {
                const matchOpt = Array.from(statusSelect.options).find(
                    (o) => o.value.toLowerCase() === String(task.status).toLowerCase()
                );
                statusSelect.value = matchOpt ? matchOpt.value : 'Open';
            }
            if (catatanInput) {
                catatanInput.value = task?.catatan ?? '';
            }

            const feedbackEl = document.getElementById('update-feedback');
            if (feedbackEl) feedbackEl.textContent = '';
        }

        function renderTable() {
            const filtered = getFilteredTasks();
            const isUnfiltered = !activeSearch && !activeStatus && !activeTipe && !activeMilestone && !activeSow;
            const displayTotal = isUnfiltered && totalExternalCount > filtered.length
                ? totalExternalCount
                : filtered.length;

            const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            const start = (currentPage - 1) * perPage;
            const slice = filtered.slice(start, start + perPage);

            tbody.innerHTML = slice.length
                ? slice.map((r) => `
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-3 py-2.5 whitespace-nowrap font-medium text-slate-800">${escapeHtml(r.id_task ?? '-')}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap">${escapeHtml(r.mitra ?? '-')}</td>
                        <td class="px-3 py-2.5 text-center">${escapeHtml(r.site_name || '-')}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap text-center">${escapeHtml(r.regional ?? '-')}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap text-center">${escapeHtml(r.sow_order ?? '-')}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap text-center">${escapeHtml(r.ttd ?? '-')}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap text-center">${escapeHtml(r.milestone ?? '-')}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap text-center">${escapeHtml(r.status ?? '-')}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap text-center">
                            <button
                                type="button"
                                data-task-id="${escapeHtml(r.id_task ?? '')}"
                                class="btn-detail rounded bg-[#0d6efd] px-3 py-1 text-xs font-medium text-white transition hover:bg-blue-600"
                            >
                                Detail
                            </button>
                        </td>
                    </tr>
                `).join('')
                : `<tr><td colspan="9" class="px-3 py-6 text-center text-slate-400">Tidak ada data task ditemukan</td></tr>`;

            const from = filtered.length === 0 ? 0 : start + 1;
            const to = Math.min(start + perPage, filtered.length);
            infoEl.textContent = `Menampilkan ${from}-${to} dari ${displayTotal} data`;

            paginationEl.innerHTML = '';
            const mkPageBtn = (label, page, disabled = false, active = false) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.innerHTML = label;
                btn.disabled = disabled;
                btn.className = `min-w-[28px] rounded border px-2 py-1 text-xs transition ${
                    active
                        ? 'border-[#0d6efd] bg-[#0d6efd] font-semibold text-white'
                        : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 disabled:opacity-40'
                }`;
                btn.addEventListener('click', () => {
                    currentPage = page;
                    renderTable();
                });
                return btn;
            };

            paginationEl.appendChild(mkPageBtn('&laquo;', 1, currentPage === 1));
            const maxVisible = 3;
            for (let p = 1; p <= Math.min(totalPages, maxVisible); p++) {
                paginationEl.appendChild(mkPageBtn(String(p), p, false, p === currentPage));
            }
            if (totalPages > maxVisible + 1) {
                const dots = document.createElement('span');
                dots.textContent = '...';
                dots.className = 'px-1.5 text-slate-400';
                paginationEl.appendChild(dots);
            }
            if (totalPages > maxVisible) {
                paginationEl.appendChild(mkPageBtn(String(totalPages), totalPages, false, currentPage === totalPages));
            }
            paginationEl.appendChild(mkPageBtn('&raquo;', totalPages, currentPage === totalPages));

            tbody.querySelectorAll('.btn-detail').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.taskId;
                    const found = tasks.find((item) => String(item.id_task) === String(id));
                    if (found) {
                        renderDetailTask(found);
                        document.getElementById('section-detail-task')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                });
            });
        }

        document.getElementById('inbox-filter-form')?.addEventListener('submit', (e) => {
            e.preventDefault();
            activeSearch = document.getElementById('inbox-search')?.value ?? '';
            activeStatus = document.getElementById('filter-status')?.value ?? '';
            activeTipe = document.getElementById('filter-tipe')?.value ?? '';
            activeMilestone = document.getElementById('filter-milestone')?.value ?? '';
            activeSow = document.getElementById('filter-sow')?.value ?? '';
            currentPage = 1;
            renderTable();
        });

        document.getElementById('btn-refresh-inbox')?.addEventListener('click', () => {
            const icon = document.getElementById('refresh-icon');
            icon?.classList.add('animate-spin');
            window.location.href = '{{ route('inbox') }}?refresh=1';
        });

        // Evaluasi field mana yang berhasil vs gagal diupdate berdasarkan payload & respons server
        function evaluateFieldResults(sentFields, responseData) {
            const failedMap = new Map(); // key -> { label, reason }
            const successList = [];

            // 1. Jika server mengirim failed_fields (array key atau map key=>reason)
            if (responseData?.failed_fields) {
                if (Array.isArray(responseData.failed_fields)) {
                    responseData.failed_fields.forEach((k) => {
                        const cleanK = String(k).trim().toLowerCase();
                        failedMap.set(cleanK, {
                            label: getFieldDisplayName(cleanK),
                            reason: 'Tidak terupdate di sheet',
                        });
                    });
                } else if (typeof responseData.failed_fields === 'object') {
                    Object.entries(responseData.failed_fields).forEach(([k, reason]) => {
                        const cleanK = String(k).trim().toLowerCase();
                        failedMap.set(cleanK, {
                            label: getFieldDisplayName(cleanK),
                            reason: typeof reason === 'string' && reason.trim() ? reason.trim() : 'Gagal terupdate di sheet',
                        });
                    });
                }
            }

            // 2. Jika server mengirim field_errors (map key=>pesan error)
            if (responseData?.field_errors && typeof responseData.field_errors === 'object') {
                Object.entries(responseData.field_errors).forEach(([k, reason]) => {
                    const cleanK = String(k).trim().toLowerCase();
                    failedMap.set(cleanK, {
                        label: getFieldDisplayName(cleanK),
                        reason: typeof reason === 'string' && reason.trim() ? reason.trim() : 'Gagal terupdate',
                    });
                });
            }

            const hasExplicitUpdatedFields = responseData?.updated_fields && typeof responseData.updated_fields === 'object';
            const serverTask = responseData?.task && typeof responseData.task === 'object' ? responseData.task : null;

            Object.entries(sentFields).forEach(([key, sentVal]) => {
                const cleanKey = String(key).trim().toLowerCase();
                const sentStr = normalizeComparable(sentVal);

                // Lewati field kosong yang memang tidak diisi oleh user
                if (sentStr === '') return;

                if (failedMap.has(cleanKey)) {
                    return;
                }

                // Jika server mengembalikan daftar updated_fields secara eksplisit, cek apakah key ada di sana
                if (hasExplicitUpdatedFields && !Object.prototype.hasOwnProperty.call(responseData.updated_fields, cleanKey)) {
                    failedMap.set(cleanKey, {
                        label: getFieldDisplayName(cleanKey),
                        reason: 'Tidak masuk dalam daftar kolom yang terupdate',
                    });
                    return;
                }

                // Jika server mengembalikan objek task terbaru, cek apakah nilainya sesuai
                if (serverTask) {
                    if (cleanKey === 'status_av') {
                        const actualStatus = normalizeComparable(serverTask.status ?? serverTask.col_av);
                        if (actualStatus && actualStatus.toLowerCase() !== sentStr.toLowerCase()) {
                            failedMap.set(cleanKey, {
                                label: getFieldDisplayName(cleanKey),
                                reason: `Nilai di sheet tetap "${actualStatus}"`,
                            });
                            return;
                        }
                    } else if (cleanKey === 'catatan') {
                        const actualAx = normalizeComparable(serverTask.col_ax);
                        if (!actualAx || !actualAx.toLowerCase().includes(sentStr.toLowerCase())) {
                            failedMap.set(cleanKey, {
                                label: getFieldDisplayName(cleanKey),
                                reason: 'Catatan belum tercatat pada kolom AX',
                            });
                            return;
                        }
                    } else {
                        const colProp = `col_${cleanKey}`;
                        if (Object.prototype.hasOwnProperty.call(serverTask, colProp)) {
                            const actualVal = normalizeComparable(serverTask[colProp]);
                            if (actualVal.toLowerCase() !== sentStr.toLowerCase()) {
                                failedMap.set(cleanKey, {
                                    label: getFieldDisplayName(cleanKey),
                                    reason: actualVal ? `Nilai di sheet "${actualVal}"` : 'Nilai kosong di sheet',
                                });
                                return;
                            }
                        }
                    }
                }

                successList.push(`${getFieldDisplayName(cleanKey)}: ${sentStr}`);
            });

            return {
                failedItems: Array.from(failedMap.values()),
                successItems: successList,
            };
        }

        // Submit Form khusus SO & AREA
        document.getElementById('so-area-update-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const feedback = document.getElementById('so-update-feedback');
            const submitBtn = e.target.querySelector('button[type="submit"]');

            if (!selectedTask) {
                if (feedback) {
                    feedback.className = 'text-[11px] font-medium text-amber-600';
                    feedback.textContent = 'Pilih salah satu task dengan klik tombol Detail terlebih dahulu.';
                }
                openUpdateModal({
                    variant: 'error',
                    title: 'Task Belum Dipilih',
                    subtitle: 'Validasi Update Task',
                    message: 'Pilih salah satu task dengan klik tombol Detail terlebih dahulu sebelum menyimpan perubahan.',
                });
                return;
            }

            const fieldsPayload = {};
            soAreaEditableCols.forEach((editKey) => {
                const input = document.getElementById(`so-edit-${editKey}`);
                if (input) {
                    const rawVal = input.value.trim();
                    fieldsPayload[editKey] = editKey === 'au' ? fromDateInputValue(rawVal) : rawVal;
                }
            });

            const statusAvVal = (document.getElementById('so-update-status-av')?.value ?? '').trim();
            const catatanAxVal = (document.getElementById('so-update-catatan-ax')?.value ?? '').trim();

            const allSentForCheck = {
                ...fieldsPayload,
                status_av: statusAvVal,
                ...(catatanAxVal !== '' ? { catatan: catatanAxVal } : {}),
            };

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menyimpan...';
            }
            if (feedback) {
                feedback.className = 'text-[11px] font-medium text-slate-500';
                feedback.textContent = 'Menyimpan perubahan ke Google Sheet...';
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch('{{ route('inbox.update-catatan') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        mode: 'so_area_update',
                        col_b: selectedTask.col_b ?? '',
                        col_bk: selectedTask.col_bk ?? '',
                        fields: fieldsPayload,
                        status_av: statusAvVal,
                        catatan: catatanAxVal,
                    }),
                });

                let data = {};
                try {
                    data = await res.json();
                } catch (_) {
                    data = {};
                }

                const { failedItems, successItems } = evaluateFieldResults(allSentForCheck, data);

                if (!res.ok || !data.success || failedItems.length > 0) {
                    const hasPartialSuccess = successItems.length > 0 && failedItems.length > 0;

                    if (successItems.length > 0) {
                        const updatedPatch = {};
                        const applied = data.updated_fields && typeof data.updated_fields === 'object'
                            ? data.updated_fields
                            : fieldsPayload;

                        Object.keys(applied).forEach((editKey) => {
                            const isFailed = failedItems.some((f) => f.label.endsWith(`(${editKey.toUpperCase()})`));
                            if (!isFailed) {
                                updatedPatch[`col_${editKey}`] = applied[editKey] || '-';
                            }
                        });

                        if (statusAvVal !== '' && !failedItems.some((f) => f.label.includes('(AV)'))) {
                            updatedPatch.status = statusAvVal;
                            updatedPatch.col_av = statusAvVal;
                        }

                        if (data.updated_ax && !failedItems.some((f) => f.label.includes('(AX)'))) {
                            updatedPatch.col_ax = data.updated_ax;
                        }

                        tasks = tasks.map((item) =>
                            String(item.col_b) === String(selectedTask.col_b)
                                ? { ...item, ...updatedPatch }
                                : item
                        );
                        selectedTask = { ...selectedTask, ...updatedPatch };
                        populateSoAreaDetail(selectedTask, true);
                        renderTable();
                    }

                    const errMsg = hasPartialSuccess
                        ? (data.message || 'Sebagian kolom berhasil diupdate, namun ada column yang gagal terupdate.')
                        : (data.message || 'Gagal menyimpan perubahan ke Google Sheet.');

                    if (feedback) {
                        feedback.className = hasPartialSuccess
                            ? 'text-[11px] font-medium text-amber-600'
                            : 'text-[11px] font-medium text-red-600';
                        feedback.textContent = errMsg;
                    }

                    openUpdateModal({
                        variant: hasPartialSuccess ? 'partial' : 'error',
                        title: hasPartialSuccess ? 'Update Sebagian Gagal' : 'Gagal Update Data',
                        subtitle: `Task ID: ${selectedTask.id_task || selectedTask.col_b || '-'}`,
                        message: errMsg,
                        failedItems,
                        successItems,
                    });
                    return;
                }

                const updatedPatch = {};
                const applied = data.updated_fields && typeof data.updated_fields === 'object'
                    ? data.updated_fields
                    : fieldsPayload;

                Object.keys(applied).forEach((editKey) => {
                    updatedPatch[`col_${editKey}`] = applied[editKey] || '-';
                });

                if (statusAvVal !== '') {
                    updatedPatch.status = statusAvVal;
                    updatedPatch.col_av = statusAvVal;
                }

                if (data.updated_ax) {
                    updatedPatch.col_ax = data.updated_ax;
                }

                tasks = tasks.map((item) =>
                    String(item.col_b) === String(selectedTask.col_b)
                        ? { ...item, ...updatedPatch }
                        : item
                );

                selectedTask = { ...selectedTask, ...updatedPatch };
                populateSoAreaDetail(selectedTask, true);
                renderTable();

                const okMsg = data.message || 'Perubahan berhasil disimpan ke Google Sheet.';
                if (feedback) {
                    feedback.className = 'text-[11px] font-medium text-emerald-600';
                    feedback.textContent = okMsg;
                }

                openUpdateModal({
                    variant: 'success',
                    title: 'Berhasil Diupdate',
                    subtitle: `Task ID: ${selectedTask.id_task || selectedTask.col_b || '-'}`,
                    message: okMsg,
                    successItems,
                });
            } catch (err) {
                const netMsg = 'Terjadi kesalahan koneksi saat menyimpan perubahan.';
                if (feedback) {
                    feedback.className = 'text-[11px] font-medium text-red-600';
                    feedback.textContent = netMsg;
                }
                openUpdateModal({
                    variant: 'error',
                    title: 'Gagal Update Data',
                    subtitle: `Task ID: ${selectedTask.id_task || selectedTask.col_b || '-'}`,
                    message: netMsg,
                    failedItems: Object.keys(allSentForCheck)
                        .filter((k) => normalizeComparable(allSentForCheck[k]) !== '')
                        .map((k) => ({
                            label: getFieldDisplayName(k),
                            reason: 'Tidak terkirim karena koneksi terputus / gagal',
                        })),
                });
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Simpan Perubahan';
                }
            }
        });

        // Submit Form Standar (selain SO & AREA)
        document.getElementById('update-task-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const feedback = document.getElementById('update-feedback');
            const submitBtn = e.target.querySelector('button[type="submit"]');

            if (!selectedTask) {
                if (feedback) {
                    feedback.className = 'text-[11px] font-medium text-amber-600';
                    feedback.textContent = 'Pilih salah satu task dengan klik tombol Detail terlebih dahulu.';
                }
                openUpdateModal({
                    variant: 'error',
                    title: 'Task Belum Dipilih',
                    subtitle: 'Validasi Update Catatan',
                    message: 'Pilih salah satu task dengan klik tombol Detail terlebih dahulu sebelum menyimpan catatan.',
                });
                return;
            }

            const newCatatan = (document.getElementById('update-catatan')?.value ?? '').trim();
            if (!newCatatan) {
                if (feedback) {
                    feedback.className = 'text-[11px] font-medium text-amber-600';
                    feedback.textContent = 'Isian Catatan / Kendala tidak boleh kosong.';
                }
                openUpdateModal({
                    variant: 'error',
                    title: 'Catatan Kosong',
                    subtitle: 'Validasi Update Catatan',
                    message: 'Isian Catatan / Kendala tidak boleh kosong.',
                });
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menyimpan...';
            }
            if (feedback) {
                feedback.className = 'text-[11px] font-medium text-slate-500';
                feedback.textContent = 'Mengirim ke Google Sheet...';
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch('{{ route('inbox.update-catatan') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        col_b: selectedTask.col_b ?? '',
                        col_bk: selectedTask.col_bk ?? '',
                        catatan: newCatatan,
                    }),
                });

                let data = {};
                try {
                    data = await res.json();
                } catch (_) {
                    data = {};
                }

                if (!res.ok || !data.success) {
                    const errMsg = data.message || 'Gagal menyimpan catatan ke Google Sheet.';
                    if (feedback) {
                        feedback.className = 'text-[11px] font-medium text-red-600';
                        feedback.textContent = errMsg;
                    }
                    openUpdateModal({
                        variant: 'error',
                        title: 'Gagal Update Catatan',
                        subtitle: `Task ID: ${selectedTask.id_task || selectedTask.col_b || '-'}`,
                        message: errMsg,
                        failedItems: [{
                            label: getFieldDisplayName('catatan'),
                            reason: errMsg,
                        }],
                    });
                    return;
                }

                const updatedAx = data.updated_ax ?? newCatatan;
                tasks = tasks.map((item) =>
                    String(item.col_b) === String(selectedTask.col_b)
                        ? { ...item, col_ax: updatedAx, catatan: '' }
                        : item
                );

                selectedTask = { ...selectedTask, col_ax: updatedAx, catatan: '' };

                const historyAxEl = document.getElementById('history-detail-ax');
                if (historyAxEl) {
                    historyAxEl.value = updatedAx || '';
                }

                const catatanInput = document.getElementById('update-catatan');
                if (catatanInput) catatanInput.value = '';

                renderTable();

                const okMsg = data.message || 'Catatan berhasil disimpan ke Google Sheet.';
                if (feedback) {
                    feedback.className = 'text-[11px] font-medium text-emerald-600';
                    feedback.textContent = okMsg;
                }

                openUpdateModal({
                    variant: 'success',
                    title: 'Berhasil Diupdate',
                    subtitle: `Task ID: ${selectedTask.id_task || selectedTask.col_b || '-'}`,
                    message: okMsg,
                    successItems: [`${getFieldDisplayName('catatan')}: ${newCatatan}`],
                });
            } catch (err) {
                const netMsg = 'Terjadi kesalahan koneksi saat menyimpan perubahan.';
                if (feedback) {
                    feedback.className = 'text-[11px] font-medium text-red-600';
                    feedback.textContent = netMsg;
                }
                openUpdateModal({
                    variant: 'error',
                    title: 'Gagal Update Catatan',
                    subtitle: `Task ID: ${selectedTask.id_task || selectedTask.col_b || '-'}`,
                    message: netMsg,
                    failedItems: [{
                        label: getFieldDisplayName('catatan'),
                        reason: 'Tidak terkirim karena kesalahan koneksi',
                    }],
                });
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Simpan Perubahan';
                }
            }
        });

        renderTable();
    </script>
</body>
</html>
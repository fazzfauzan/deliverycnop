<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return session()->has('sheet_user')
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::middleware('sheet.auth')->group(function () {
    $fetchSheetDashboardData = function (string $loker, bool $forceRefresh = false): array {
        $loker = strtoupper(trim($loker)) ?: 'AREA';
        $url = config('services.google_sheet.dashboard_url') ?: env('GOOGLE_SHEET_DASHBOARD_URL');

        $defaultLabels = [
            'b' => 'B', 'd' => 'D', 'f' => 'F', 'h' => 'H', 'i' => 'I',
            'm' => 'M', 'n' => 'N', 'o' => 'O', 'y' => 'Y', 'au' => 'AU',
            'av' => 'AV', 'ax' => 'AX', 'az' => 'AZ',
        ];

        $default = [
            'summary' => [
                'total_task'   => 0,
                'open_task'    => 0,
                'issue'        => 0,
                'confirmation' => 0,
                'other'        => 0,
            ],
            'details' => [
                'total'        => [],
                'open'         => [],
                'issue'        => [],
                'confirmation' => [],
                'other'        => [],
            ],
            'column_labels'          => $defaultLabels,
            'sebaran_responsibility' => [],
            'sebaran_y'              => [],
            'new_site_on_air'        => [],
        ];

        $cacheKey = "sheet_dashboard_data_{$loker}";

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        } else {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && ! empty($cached['details']['total'])) {
                return $cached;
            }
        }

        if (! $url) {
            Log::warning('Google Sheet dashboard_url kosong.');
            return $default;
        }

        try {
            $response = Http::withoutVerifying()
                ->withOptions([
                    'allow_redirects' => true,
                ])
                ->timeout(45)
                ->get($url, [
                    'loker' => $loker,
                ]);

            if (! $response->successful()) {
                Log::error('Google Sheet HTTP gagal', [
                    'loker'  => $loker,
                    'status' => $response->status(),
                    'body'   => substr($response->body(), 0, 500),
                ]);
                return $default;
            }

            $json = $response->json();

            if (! is_array($json) || ! ($json['success'] ?? false)) {
                Log::error('Google Sheet JSON tidak valid / success false', [
                    'loker' => $loker,
                    'body'  => substr($response->body(), 0, 500),
                ]);
                return $default;
            }

            $details = [
                'total'        => is_array($json['details']['total'] ?? null) ? $json['details']['total'] : [],
                'open'         => is_array($json['details']['open'] ?? null) ? $json['details']['open'] : [],
                'issue'        => is_array($json['details']['issue'] ?? null) ? $json['details']['issue'] : [],
                'confirmation' => is_array($json['details']['confirmation'] ?? null) ? $json['details']['confirmation'] : [],
                'other'        => is_array($json['details']['other'] ?? null) ? $json['details']['other'] : [],
            ];

            $summary = [
                'total_task'   => (int) ($json['summary']['total_task'] ?? count($details['total'])),
                'open_task'    => (int) ($json['summary']['open_task'] ?? count($details['open'])),
                'issue'        => (int) ($json['summary']['issue'] ?? count($details['issue'])),
                'confirmation' => (int) ($json['summary']['confirmation'] ?? count($details['confirmation'])),
                'other'        => (int) ($json['summary']['other'] ?? count($details['other'])),
            ];

            $labels = array_merge(
                $defaultLabels,
                is_array($json['column_labels'] ?? null) ? $json['column_labels'] : []
            );

            $result = [
                'summary'                => $summary,
                'details'                => $details,
                'column_labels'          => $labels,
                'sebaran_responsibility' => is_array($json['sebaran_responsibility'] ?? null) ? $json['sebaran_responsibility'] : [],
                'sebaran_y'              => is_array($json['sebaran_y'] ?? null) ? $json['sebaran_y'] : [],
                'new_site_on_air'        => is_array($json['new_site_on_air'] ?? null) ? array_slice($json['new_site_on_air'], 0, 10) : [],
            ];

            if (! empty($details['total'])) {
                Cache::put($cacheKey, $result, 60);
            }

            return $result;
        } catch (\Throwable $e) {
            Log::error('Google Sheet Exception: ' . $e->getMessage(), [
                'loker' => $loker,
            ]);
            return $default;
        }
    };

    Route::get('/dashboard', function () use ($fetchSheetDashboardData) {
        $user  = session('sheet_user', []);
        $loker = strtoupper(trim((string) ($user['loker'] ?? 'AREA'))) ?: 'AREA';

        $forceRefresh  = request()->boolean('refresh');
        $dashboardData = $fetchSheetDashboardData($loker, $forceRefresh);

        return view('dashboard', [
            'user'                   => $user,
            'summary'                => $dashboardData['summary'],
            'details'                => $dashboardData['details'],
            'column_labels'          => $dashboardData['column_labels'],
            'sebaran_responsibility' => $dashboardData['sebaran_responsibility'],
            'sebaran_y'              => $dashboardData['sebaran_y'],
            'new_site_on_air'        => $dashboardData['new_site_on_air'],
        ]);
    })->name('dashboard');

    Route::get('/inbox', function () use ($fetchSheetDashboardData) {
        $user    = session('sheet_user', []);
        $subunit = strtoupper(trim((string) ($user['subunit'] ?? '')));
        $loker   = strtoupper(trim((string) ($user['loker'] ?? 'AREA'))) ?: 'AREA';

        $forceRefresh  = request()->boolean('refresh');
        $dashboardData = $fetchSheetDashboardData($loker, $forceRefresh);
        $details       = $dashboardData['details'] ?? [];

        $defaultLabels = [
            'b' => 'B', 'd' => 'D', 'f' => 'F', 'h' => 'H', 'i' => 'I',
            'm' => 'M', 'n' => 'N', 'o' => 'O', 'y' => 'Y', 'au' => 'AU',
            'av' => 'AV', 'ax' => 'AX', 'az' => 'AZ',
        ];

        $columnLabels = array_merge(
            $defaultLabels,
            is_array($dashboardData['column_labels'] ?? null) ? $dashboardData['column_labels'] : []
        );

        $sourceRows = ! empty($details['total']) && is_array($details['total'])
            ? $details['total']
            : (is_array($details['other'] ?? null) ? $details['other'] : []);

        $allowedAz = null;
        $requiredZ = null;

        if ($subunit === 'MBB' && $loker === 'JABAT') {
            $allowedAz = ['MBB/SO'];
            $requiredZ = 'JAKARTA BANTEN';
        } elseif ($subunit === 'MBB' && $loker === 'EASTERN') {
            $allowedAz = ['MBB/SO'];
            $requiredZ = 'EASTERN JABOTABEK';
        } elseif ($subunit === 'MBB' && $loker === 'JABAR') {
            $allowedAz = ['MBB/SO'];
            $requiredZ = 'JABAR';
        } elseif ($subunit === 'SO' && $loker === 'AREA') {
            $allowedAz = ['MBB/SO', 'SO'];
            $requiredZ = null;
        }

        $filteredRows = collect($sourceRows)->filter(function ($row) use ($allowedAz, $requiredZ) {
            if (! is_array($row)) {
                return false;
            }

            $colB = strtoupper(trim((string) ($row['b'] ?? '')));
            if ($colB === '' || $colB === '-') {
                return false;
            }

            if ($allowedAz !== null) {
                $colAz = strtoupper(trim((string) ($row['az'] ?? '')));
                if (! in_array($colAz, $allowedAz, true)) {
                    return false;
                }
            }

            if ($requiredZ !== null) {
                $colZ = strtoupper(trim((string) ($row['z'] ?? '')));
                if ($colZ !== $requiredZ) {
                    return false;
                }
            }

            return true;
        })->values();

        $tasks = $filteredRows->map(function ($row) {
            return [
                'id_task'   => $row['d'] ?? '-',
                'mitra'     => $row['az'] ?? '-',
                'site_name' => ($row['f'] ?? '-') !== '-' ? $row['f'] : '',
                'regional'  => $row['y'] ?? '-',
                'sow_order' => $row['h'] ?? '-',
                'ttd'       => $row['n'] ?? '-',
                'milestone' => $row['o'] ?? '-',
                'status'    => $row['av'] ?? '-',
                'catatan'   => '',
            ];
        })->values()->all();

        $totalCount = $allowedAz !== null || $requiredZ !== null
            ? count($tasks)
            : (int) ($dashboardData['summary']['total_task'] ?? count($tasks));

        return view('inbox', [
            'user'          => $user,
            'tasks'         => $tasks,
            'total_count'   => $totalCount,
            'column_labels' => $columnLabels,
        ]);
    })->name('inbox');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
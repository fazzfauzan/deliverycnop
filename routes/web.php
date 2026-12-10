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
    Route::get('/dashboard', function () {
        $user  = session('sheet_user', []);
        $loker = strtoupper(trim((string) ($user['loker'] ?? 'AREA')));
        if ($loker === '') {
            $loker = 'AREA';
        }

        $url = config('services.google_sheet.dashboard_url');

        $dashboardData = Cache::remember("sheet_dashboard_data_{$loker}", 60, function () use ($url, $loker) {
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

            if (! $url) {
                Log::warning('Google Sheet dashboard_url kosong.');
                return $default;
            }

            try {
                $response = Http::withoutVerifying()
                    ->timeout(30)
                    ->get($url, [
                        'loker' => $loker,
                    ]);

                if (! $response->successful()) {
                    Log::error('Google Sheet HTTP gagal', [
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);
                    return $default;
                }

                $json = $response->json();

                if (! is_array($json) || ! ($json['success'] ?? false)) {
                    Log::error('Google Sheet JSON tidak valid / success false', [
                        'body' => $response->body(),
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

                $sebaranResponsibility = is_array($json['sebaran_responsibility'] ?? null)
                    ? $json['sebaran_responsibility']
                    : [];

                $sebaranY = is_array($json['sebaran_y'] ?? null)
                    ? $json['sebaran_y']
                    : [];

                $newSiteOnAir = is_array($json['new_site_on_air'] ?? null)
                    ? array_slice($json['new_site_on_air'], 0, 10)
                    : [];

                return [
                    'summary'                => $summary,
                    'details'                => $details,
                    'column_labels'          => $labels,
                    'sebaran_responsibility' => $sebaranResponsibility,
                    'sebaran_y'              => $sebaranY,
                    'new_site_on_air'        => $newSiteOnAir,
                ];
            } catch (\Throwable $e) {
                Log::error('Google Sheet Exception: ' . $e->getMessage());
                return $default;
            }
        });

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

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
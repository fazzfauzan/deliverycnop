<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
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
                'm' => 'M', 'n' => 'N', 'au' => 'AU', 'av' => 'AV', 'ax' => 'AX',
                'az' => 'AZ',
            ];

            $default = [
                'summary' => [
                    'total_task'   => 0,
                    'open_task'    => 0,
                    'issue'        => 0,
                    'confirmation' => 0,
                ],
                'details' => [
                    'total'        => [],
                    'open'         => [],
                    'issue'        => [],
                    'confirmation' => [],
                ],
                'column_labels' => $defaultLabels,
            ];

            if (! $url) {
                return $default;
            }

            try {
                $response = Http::timeout(25)->get($url, [
                    'loker' => $loker,
                ]);

                if (! $response->successful()) {
                    return $default;
                }

                $json = $response->json();

                if (! ($json['success'] ?? false)) {
                    return $default;
                }

                $details = [
                    'total'        => is_array($json['details']['total'] ?? null) ? $json['details']['total'] : [],
                    'open'         => is_array($json['details']['open'] ?? null) ? $json['details']['open'] : [],
                    'issue'        => is_array($json['details']['issue'] ?? null) ? $json['details']['issue'] : [],
                    'confirmation' => is_array($json['details']['confirmation'] ?? null) ? $json['details']['confirmation'] : [],
                ];

                $summary = [
                    'total_task'   => (int) ($json['summary']['total_task'] ?? count($details['total'])),
                    'open_task'    => (int) ($json['summary']['open_task'] ?? count($details['open'])),
                    'issue'        => (int) ($json['summary']['issue'] ?? count($details['issue'])),
                    'confirmation' => (int) ($json['summary']['confirmation'] ?? count($details['confirmation'])),
                ];

                $labels = array_merge(
                    $defaultLabels,
                    is_array($json['column_labels'] ?? null) ? $json['column_labels'] : []
                );

                return [
                    'summary'       => $summary,
                    'details'       => $details,
                    'column_labels' => $labels,
                ];
            } catch (\Throwable $e) {
                return $default;
            }
        });

        return view('dashboard', [
            'user'          => $user,
            'summary'       => $dashboardData['summary'],
            'details'       => $dashboardData['details'],
            'column_labels' => $dashboardData['column_labels'],
        ]);
    })->name('dashboard');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

class LoginController extends Controller
{
    public function create()
    {
        if (session()->has('sheet_user')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $url = config('services.google_sheet.users_url');

        if (! $url) {
            return back()->withErrors([
                'username' => 'URL Google Apps Script belum dikonfigurasi.',
            ])->onlyInput('username');
        }

        try {
            $response = Http::timeout(15)->get($url);
        } catch (Throwable $e) {
            return back()->withErrors([
                'username' => 'Gagal menghubungi server data user: ' . $e->getMessage(),
            ])->onlyInput('username');
        }

        if ($response->failed()) {
            return back()->withErrors([
                'username' => 'Respons Apps Script gagal (HTTP ' . $response->status() . ').',
            ])->onlyInput('username');
        }

        $payload = $response->json();
        $users = $payload['users'] ?? [];

        if (! ($payload['success'] ?? false) || ! is_array($users)) {
            return back()->withErrors([
                'username' => 'Format data dari Apps Script tidak valid.',
            ])->onlyInput('username');
        }

        $inputUsername = trim($credentials['username']);
        $inputPassword = $credentials['password'];

        $matchedUser = collect($users)->first(function ($item) use ($inputUsername, $inputPassword) {
            $sheetUsername = trim((string) ($item['username'] ?? ''));
            $sheetPassword = (string) ($item['password'] ?? '');

            $usernameMatch = $sheetUsername !== '' && $sheetUsername === $inputUsername;
            $passwordMatch = $sheetPassword !== ''
                && (
                    hash_equals($sheetPassword, $inputPassword)
                    || (str_starts_with($sheetPassword, '$2y$') && password_verify($inputPassword, $sheetPassword))
                );

            return $usernameMatch && $passwordMatch;
        });

        if (! $matchedUser) {
            return back()->withErrors([
                'username' => 'Username atau password salah.',
            ])->onlyInput('username');
        }

        $request->session()->regenerate();
        $request->session()->put('sheet_user', [
            'username' => (string) ($matchedUser['username'] ?? ''),
            'name'     => (string) ($matchedUser['name'] ?? ''),
            'email'    => (string) ($matchedUser['email'] ?? ''),
            'loker'    => (string) ($matchedUser['loker'] ?? ''),
            'subunit'  => (string) ($matchedUser['SUBUNIT'] ?? $matchedUser['subunit'] ?? ''),
            'area'     => (string) ($matchedUser['AREA'] ?? $matchedUser['area'] ?? ''),
        ]);

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        $request->session()->forget('sheet_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ServOps</title>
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
<body class="min-h-screen w-full overflow-x-hidden bg-[#f8f9fa] text-slate-900">
    <div class="flex min-h-screen w-full flex-col lg:flex-row">
        {{-- Panel Kiri: Branding --}}
        <div class="flex flex-1 flex-col items-center justify-center bg-[#f8f9fa] px-6 py-12 lg:py-0">
            <div class="text-center select-none">
                <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-[#0d6efd]">
                    ServOps
                </h1>
                <p class="mt-1.5 text-xs sm:text-sm font-normal text-[#6c757d]">
                    Service Operation Area 2
                </p>
            </div>
        </div>

        {{-- Panel Kanan: Form Login --}}
        <div class="flex w-full lg:w-[420px] xl:w-[460px] shrink-0 flex-col items-center justify-center bg-[#0f213a] px-8 py-14 text-white">
            <div class="w-full max-w-[290px]">
                <h2 class="mb-7 text-center text-2xl font-semibold tracking-wide text-white">
                    Login
                </h2>

                @if ($errors->any())
                    <div class="mb-4 rounded-md border border-red-400/40 bg-red-500/20 px-3 py-2 text-center text-xs text-red-200">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="username" class="sr-only">Username</label>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            value="{{ old('username') }}"
                            placeholder="940222"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full rounded-md border border-slate-300 bg-[#e9edf2] px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-500 shadow-sm focus:border-[#0d6efd] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0d6efd]/40"
                        >
                    </div>

                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="••••••••••••"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-md border border-slate-300 bg-[#e9edf2] px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-500 shadow-sm focus:border-[#0d6efd] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0d6efd]/40"
                        >
                    </div>

                    <div class="pt-1">
                        <button
                            type="submit"
                            class="w-full rounded-md bg-[#0d6efd] px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow transition hover:bg-[#0b5ed7] focus:outline-none focus:ring-2 focus:ring-[#0d6efd]/60 active:scale-[0.99]"
                        >
                            LOGIN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Bhousekeeper') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary-from: #6da46f;
            --primary-to: #9ad3a6;
            --surface: rgba(255, 255, 255, 0.94);
            --border: #e5e7eb;
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.06);
        }
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            background: radial-gradient(circle at 20% 20%, #f0f7f2, #e6efe8 40%, #dfe8e2 70%), linear-gradient(135deg, #f4f8f5, #e6f0ea);
            color: #1f3b2d;
        }
        .surface-card {
            background: var(--surface);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-soft);
            backdrop-filter: saturate(1.2) blur(6px);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-from), var(--primary-to));
            color: white;
            box-shadow: 0 10px 25px rgba(109, 164, 111, 0.25);
        }
        .btn-primary:hover {
            filter: brightness(1.02);
        }
        .input-modern {
            border: 1px solid var(--border);
            background: #fff;
            transition: box-shadow 0.15s, border-color 0.15s;
        }
        .input-modern:focus {
            border-color: var(--primary-from);
            box-shadow: 0 0 0 3px rgba(109, 164, 111, 0.18);
        }
    </style>
</head>
@php($user = Auth::user())
<body class="min-h-screen bg-[#f2f5f0] text-slate-800">
    <div class="min-h-screen flex flex-col">
        <!-- Top Bar -->
        <div class="bg-white/85 backdrop-blur-md border-b border-gray-200 shadow-sm">
            <div class="flex items-center h-12 px-3 gap-3">
                <div class="w-7 h-7 rounded bg-gradient-to-br from-[#9ad3a6] to-[#6aa87c] flex items-center justify-center text-white text-sm shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M3 10.5 12 4l9 6.5M4.5 9.75V20a.75.75 0 0 0 .75.75H9v-4.5a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 .75.75v4.5h3.75a.75.75 0 0 0 .75-.75V9.75"/>
                    </svg>
                </div>
                <span class="font-semibold text-sm text-[#4c5f55]">Bhousekeeper</span>
                <div class="flex-1 flex justify-center">
                    <div class="hidden md:flex items-center bg-white/90 border border-gray-200 rounded-full px-3 h-8 shadow-inner w-full max-w-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 5.25 5.25 7.5 7.5 0 0 0 16.65 16.65Z"/>
                        </svg>
                        <input type="search" placeholder="Search everything..." class="ml-2 bg-transparent text-xs text-gray-600 placeholder:text-gray-400 focus:outline-none w-full">
                    </div>
                </div>
                <div class="flex items-center gap-3 text-xs text-[#4c5f55]">
                    <span class="hidden sm:inline font-medium">{{ $user?->name }}</span>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1 px-3 h-8 rounded bg-gray-100 text-[#4c5f55] hover:bg-gray-200 transition border border-gray-200 text-[11px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-7.5A2.25 2.25 0 0 0 3.75 5.25v13.5A2.25 2.25 0 0 0 6 21h7.5a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/>
                                </svg>
                                Logout
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Ribbon Tabs -->
            <div class="h-10 bg-[#e9f1eb] flex items-center px-3 gap-2 overflow-x-auto">
                @foreach (($tabs ?? [
                    ['label' => 'Dashboard', 'route' => route('dashboard')],
                    ['label' => 'Rooms & Beds', 'route' => url('/rooms')],
                    ['label' => 'Boarders', 'route' => url('/boarders')],
                    ['label' => 'Invoices', 'route' => url('/invoices')],
                    ['label' => 'Payments', 'route' => url('/payments')],
                    ['label' => 'Analytics', 'route' => url('/analytics')],
                ]) as $tab)
                    <a href="{{ $tab['route'] }}" class="px-3 h-7 inline-flex items-center text-[11px] rounded bg-white text-[#4c5f55] border border-gray-200 hover:bg-gray-100 shadow-sm whitespace-nowrap">
                        {{ $tab['label'] }}
                    </a>
                @endforeach
            </div>

            <!-- Ribbon Toolbar -->
            <div class="h-12 bg-white border-t border-gray-200 flex items-center px-3 gap-3 shadow-sm">
                <button class="px-3 h-9 rounded bg-gradient-to-r from-[#6da46f] to-[#9ad3a6] text-white text-xs font-semibold shadow hover:shadow-md transition">
                    Export Data
                </button>
            </div>
        </div>

        <main class="flex-1 p-5">
            @yield('content')
        </main>
    </div>
    <script>
        // Simple modal controller for per-page add forms
        document.addEventListener('click', (e) => {
            const openBtn = e.target.closest('[data-open-modal]');
            if (openBtn) {
                const id = openBtn.getAttribute('data-open-modal');
                const modal = document.querySelector(`[data-modal="${id}"]`);
                if (modal) modal.classList.remove('hidden');
            }
            const closeBtn = e.target.closest('[data-close-modal]');
            if (closeBtn) {
                const id = closeBtn.getAttribute('data-close-modal');
                const modal = document.querySelector(`[data-modal="${id}"]`);
                if (modal) modal.classList.add('hidden');
            }
            const overlay = e.target.closest('[data-modal]');
            if (overlay && e.target === overlay) {
                overlay.classList.add('hidden');
            }
        });
    </script>
</body>
</html>

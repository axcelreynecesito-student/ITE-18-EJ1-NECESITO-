<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Bhousekeeper</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#b7e0cf] via-[#c9e7d6] to-[#9db6b0] flex items-center justify-center p-5">
    <div class="w-full max-w-6xl bg-white/40 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/30">
        <div class="flex flex-col lg:flex-row">
            <!-- Left gradient panel -->
            <div class="lg:w-1/2 bg-gradient-to-br from-[#a5bdf5] via-[#b7a8f5] to-[#c9a9ed] p-10 flex flex-col justify-center items-start text-white relative">
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute w-64 h-64 bg-white/15 rounded-full blur-3xl -top-10 -left-6"></div>
                    <div class="absolute w-72 h-72 bg-white/10 rounded-full blur-3xl bottom-0 right-0"></div>
                </div>
                <div class="relative w-16 h-16 rounded-2xl bg-white/30 backdrop-blur flex items-center justify-center shadow-lg mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10.5 12 4l9 6.5M4.5 9.75V20a.75.75 0 0 0 .75.75H9v-4.5a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 .75.75v4.5h3.75a.75.75 0 0 0 .75-.75V9.75"/>
                    </svg>
                </div>
                <h1 class="relative text-4xl font-semibold mb-4">Bhousekeeper</h1>
                <p class="relative text-lg text-white/90 mb-10 leading-relaxed max-w-md">
                    Streamline your boarding house operations with modern management tools.
                </p>
                <div class="relative grid grid-cols-3 gap-4 w-full max-w-xl">
                    @foreach ([['48+','Properties'],['124','Active Users'],['99%','Success Rate']] as [$value,$label])
                        <div class="bg-white/25 backdrop-blur-md rounded-2xl p-4 text-center shadow-lg border border-white/30">
                            <div class="text-xl font-semibold">{{ $value }}</div>
                            <div class="text-sm text-white/85">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right form panel -->
            <div class="lg:w-1/2 bg-[#2f2b3b] text-white px-8 py-10 flex items-center">
                <div class="w-full max-w-md mx-auto">
                    <h2 class="text-3xl font-semibold mb-2">Log In</h2>
                    <p class="text-white/60 mb-6 text-sm">Enter your credentials to access your account</p>

                    @if (session('status'))
                        <div class="mb-4 p-3 bg-green-500/10 border border-green-500/20 rounded-xl text-green-300 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-500/10 border border-red-500/20 rounded-xl text-red-300 text-sm">
                            Please fix the highlighted fields below.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf
                        <div>
                            <label class="block text-white/70 text-xs mb-2" for="email">Email Address</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                                class="w-full h-11 px-4 bg-white/10 border border-white/15 rounded-lg text-sm text-white placeholder:text-white/30 focus:border-[#a5bdf5] focus:ring-2 focus:ring-[#a5bdf5]/30 outline-none transition"
                                placeholder="you@example.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-white/70 text-xs mb-2" for="password">Password</label>
                            <input id="password" name="password" type="password" required
                                class="w-full h-11 px-4 bg-white/10 border border-white/15 rounded-lg text-sm text-white placeholder:text-white/30 focus:border-[#a5bdf5] focus:ring-2 focus:ring-[#a5bdf5]/30 outline-none transition"
                                placeholder="••••••••">
                            @error('password')
                                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs text-white/70">
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded bg-transparent border-white/30 text-[#a5bdf5] focus:ring-[#a5bdf5]" {{ old('remember') ? 'checked' : '' }}>
                                <span>Remember me</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-[#a5bdf5] hover:underline" href="{{ route('password.request') }}">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="w-full h-11 rounded-full bg-gradient-to-r from-[#9fa9ff] to-[#c4a8ff] text-[#2f2b3b] font-semibold shadow-md hover:shadow-lg transition">
                            Log In
                        </button>

                        <div class="text-center text-white/70 text-sm">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="text-[#a5bdf5] hover:underline font-semibold">Sign up</a>
                        </div>

                        <div class="mt-6 bg-[#1f1b29] border border-white/10 rounded-xl p-4 text-xs text-white/70">
                            <div class="text-[11px] text-white/80 font-semibold mb-1">Demo Credentials:</div>
                            <div>Email: admin@bhousekeeper.com</div>
                            <div>Password: admin123</div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


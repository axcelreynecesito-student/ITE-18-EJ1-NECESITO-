<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Bhousekeeper</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-[#C0DFD9] via-[#BCCBC9] to-[#AABBB6] flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#E9ECE6]/40 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-white/30 rounded-full blur-3xl animate-pulse"></div>
    </div>

    <div class="relative z-10 w-full max-w-5xl bg-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl overflow-hidden mx-auto mt-6">
        <div class="grid lg:grid-cols-2">
            <!-- Left Branding -->
            <div class="relative p-12 bg-gradient-to-br from-[#a8c0f0] to-[#c5a8f0] flex flex-col justify-center items-center text-white overflow-hidden">
                <div class="absolute top-10 left-10 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-10 right-10 w-80 h-80 bg-purple-400/20 rounded-full blur-3xl"></div>
                <div class="relative text-center">
                    <div class="w-24 h-24 bg-white/20 backdrop-blur-sm rounded-3xl flex items-center justify-center mb-8 mx-auto shadow-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10.5 12 4l9 6.5M4.5 9.75V20a.75.75 0 0 0 .75.75H9v-4.5a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 .75.75v4.5h3.75a.75.75 0 0 0 .75-.75V9.75"/>
                        </svg>
                    </div>
                    <h1 class="text-5xl mb-4 font-semibold">Create your account</h1>
                    <p class="text-xl text-white/90 mb-10 max-w-md mx-auto leading-relaxed">
                        Join boarding house owners who manage rooms, boarders, invoices, and payments in one place.
                    </p>
                    <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto">
                        @foreach ([['48+','Properties'],['124','Active Users'],['99%','Success Rate']] as [$value,$label])
                            <div class="bg-white/15 backdrop-blur-md rounded-2xl p-4 border border-white/20 shadow-xl text-center">
                                <div class="text-2xl mb-1">{{ $value }}</div>
                                <div class="text-sm text-white/80">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Form -->
            <div class="p-12 bg-[#352f44]">
                <div class="max-w-md mx-auto">
                    <h2 class="text-3xl text-white mb-2 font-semibold">Sign Up</h2>
                    <p class="text-white/60 mb-8">Create your account to get started</p>

                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-500/10 border border-red-500/20 rounded-xl text-red-300 text-sm">
                            Please fix the highlighted fields below.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-white/80 mb-2" for="name">Full Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                                class="w-full pl-4 pr-4 bg-white/5 border border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-2 focus:ring-[#a8c0f0]/20 rounded-xl h-12 outline-none"
                                placeholder="John Doe">
                            @error('name')
                                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-white/80 mb-2" for="email">Email Address</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                class="w-full pl-4 pr-4 bg-white/5 border border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-2 focus:ring-[#a8c0f0]/20 rounded-xl h-12 outline-none"
                                placeholder="you@example.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-white/80 mb-2" for="password">Password</label>
                            <input id="password" name="password" type="password" required
                                class="w-full pl-4 pr-4 bg-white/5 border border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-2 focus:ring-[#a8c0f0]/20 rounded-xl h-12 outline-none"
                                placeholder="••••••••">
                            @error('password')
                                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-white/80 mb-2" for="password_confirmation">Confirm Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                class="w-full pl-4 pr-4 bg-white/5 border border-white/10 text-white placeholder:text-white/30 focus:border-[#a8c0f0] focus:ring-2 focus:ring-[#a8c0f0]/20 rounded-xl h-12 outline-none"
                                placeholder="••••••••">
                            @error('password_confirmation')
                                <p class="mt-2 text-sm text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-[#a8c0f0] to-[#c5a8f0] hover:opacity-90 text-white h-12 rounded-xl shadow-lg hover:shadow-xl transition-all font-semibold">
                            Create Account
                        </button>

                        <div class="text-center text-white/70">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-[#a8c0f0] hover:underline font-semibold">Log in</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


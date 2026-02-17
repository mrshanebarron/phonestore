<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pixel & Signal') — Pixel & Signal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        volt: { 400: '#2563EB', 500: '#1D4ED8', 600: '#1E40AF' },
                        carbon: { 50: '#F8FAFC', 100: '#F1F5F9', 200: '#E2E8F0', 300: '#CBD5E1', 400: '#94A3B8', 500: '#64748B', 600: '#475569', 700: '#334155', 800: '#1E293B', 900: '#0F172A', 950: '#020617' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['Space Grotesk', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-carbon-900 font-sans antialiased">

    {{-- Navigation --}}
    <nav class="sticky top-0 z-50 bg-carbon-950/95 backdrop-blur-md border-b border-carbon-800" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-volt-400 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="font-display font-bold text-white tracking-tight">Pixel<span class="text-volt-400">&</span>Signal</span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('shop.index') }}" class="px-3 py-2 text-sm font-medium text-carbon-300 hover:text-white transition-colors">Shop</a>
                    <a href="{{ route('deals') }}" class="px-3 py-2 text-sm font-medium text-carbon-300 hover:text-white transition-colors">Deals</a>
                    <a href="{{ route('trade-in') }}" class="px-3 py-2 text-sm font-medium text-carbon-300 hover:text-white transition-colors">Trade In</a>
                    <a href="{{ route('about') }}" class="px-3 py-2 text-sm font-medium text-carbon-300 hover:text-white transition-colors">About</a>
                    <a href="{{ route('contact') }}" class="px-3 py-2 text-sm font-medium text-carbon-300 hover:text-white transition-colors">Contact</a>
                </div>

                {{-- CTA + Cart --}}
                <div class="hidden md:flex items-center gap-3">
                    <button class="p-2 text-carbon-400 hover:text-white transition-colors relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                    <button class="p-2 text-carbon-400 hover:text-white transition-colors relative">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-volt-400 text-white text-[10px] font-bold rounded-full flex items-center justify-center">0</span>
                    </button>
                </div>

                {{-- Mobile Toggle --}}
                <button @click="open = !open" class="md:hidden p-2 text-carbon-400 hover:text-white">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-cloak x-transition class="md:hidden bg-carbon-950 border-t border-carbon-800">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('shop.index') }}" class="block px-3 py-2 text-sm text-carbon-300 hover:text-white">Shop</a>
                <a href="{{ route('deals') }}" class="block px-3 py-2 text-sm text-carbon-300 hover:text-white">Deals</a>
                <a href="{{ route('trade-in') }}" class="block px-3 py-2 text-sm text-carbon-300 hover:text-white">Trade In</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-sm text-carbon-300 hover:text-white">About</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-sm text-carbon-300 hover:text-white">Contact</a>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-carbon-950 text-carbon-400 border-t border-carbon-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12">
                <div>
                    <h4 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Shop</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('brand.show', 'apple') }}" class="text-sm hover:text-white transition-colors">Apple</a></li>
                        <li><a href="{{ route('brand.show', 'samsung') }}" class="text-sm hover:text-white transition-colors">Samsung</a></li>
                        <li><a href="{{ route('brand.show', 'google') }}" class="text-sm hover:text-white transition-colors">Google</a></li>
                        <li><a href="{{ route('brand.show', 'oneplus') }}" class="text-sm hover:text-white transition-colors">OnePlus</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Offers</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('deals') }}" class="text-sm hover:text-white transition-colors">Current Deals</a></li>
                        <li><a href="{{ route('trade-in') }}" class="text-sm hover:text-white transition-colors">Trade In</a></li>
                        <li><a href="{{ route('shop.index') }}" class="text-sm hover:text-white transition-colors">Student Discount</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Support</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('contact') }}" class="text-sm hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="{{ route('about') }}" class="text-sm hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#" class="text-sm hover:text-white transition-colors">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-white uppercase tracking-wider mb-4">Legal</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('privacy') }}" class="text-sm hover:text-white transition-colors">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}" class="text-sm hover:text-white transition-colors">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-carbon-800 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 bg-volt-400 rounded-lg flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <span class="font-display font-bold text-white text-sm tracking-tight">Pixel<span class="text-volt-400">&</span>Signal</span>
                </div>
                <p class="text-xs text-carbon-500">&copy; {{ date('Y') }} Pixel & Signal. ABN 12 345 678 901. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
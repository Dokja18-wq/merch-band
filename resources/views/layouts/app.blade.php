<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TAMAGH MERCH') | Band Merch Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-brand { font-family: 'Space Grotesk', sans-serif; }
        .nav-blur { backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
        .product-card:hover .product-img { transform: scale(1.06); }
        .product-img { transition: transform 0.4s ease; }
        .badge-stock-low { animation: pulse-soft 2s infinite; }
        @keyframes pulse-soft { 0%,100% { opacity:1 } 50% { opacity:0.7 } }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #09090B; }
        ::-webkit-scrollbar-thumb { background: #3F3F46; border-radius: 3px; }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-100 antialiased min-h-screen flex flex-col overflow-x-hidden">

{{-- NAVBAR --}}
<nav class="sticky top-0 z-50 nav-blur bg-zinc-950/80 border-b border-zinc-800">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-2">

            {{-- Left: Mobile Menu Button + Logo --}}
            <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" aria-label="Menu" class="md:hidden p-2 rounded-lg text-zinc-400 hover:text-white hover:bg-zinc-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group flex-shrink-0">
                    <img src="{{ asset('images/tamagh-logo.jpg') }}" alt="TAMAGH Logo" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg object-cover border border-zinc-700 group-hover:border-red-500 transition-colors flex-shrink-0">
                    <span class="font-brand font-bold text-sm sm:text-lg tracking-wide whitespace-nowrap">TAMAGH<span class="text-red-500">.</span></span>
                </a>
            </div>

            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Toko</a>
                <a href="{{ route('home') }}?category=baju#products" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Baju</a>
                <a href="{{ route('home') }}?category=aksesoris#products" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Aksesoris</a>
                <a href="{{ route('home') }}?category=topi#products" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Topi</a>
                <a href="{{ route('home') }}?category=tas#products" class="text-sm font-medium text-zinc-400 hover:text-white transition-colors">Tas</a>
            </div>

            {{-- Right Side --}}
            <div class="flex items-center gap-1.5 sm:gap-3 flex-shrink-0">
                {{-- Pesanan Saya --}}
                <a href="{{ route('orders.my') }}" class="flex items-center gap-1.5 p-2 sm:px-3 sm:py-2 rounded-lg text-sm font-medium text-zinc-300 hover:text-white hover:bg-zinc-800 transition-all" title="Pesanan Saya">
                    <svg class="w-5 h-5 sm:w-4 sm:h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span class="hidden sm:inline">Pesanan Saya</span>
                </a>

                {{-- Cart --}}
                <a href="{{ route('cart') }}" class="relative p-2 rounded-lg text-zinc-400 hover:text-white hover:bg-zinc-800 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    @php $cartCount = collect(session('cart', []))->sum('quantity') @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                    @endif
                </a>

                {{-- Auth --}}
                @auth
                    <div class="relative group">
                        <button class="flex items-center gap-1.5 sm:gap-2 px-2.5 sm:px-3 py-1.5 sm:py-2 rounded-lg bg-zinc-800 hover:bg-zinc-700 transition-colors text-sm font-medium">
                            <div class="w-6 h-6 bg-red-600 rounded-full flex items-center justify-center text-xs font-bold">{{ substr(auth()->user()->name,0,1) }}</div>
                            <span class="hidden sm:block max-w-24 truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="absolute right-0 top-full mt-1 w-48 bg-zinc-900 border border-zinc-700 rounded-xl shadow-xl invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all duration-200 py-1">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-zinc-300 hover:bg-zinc-800 hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                    Dashboard Admin
                                </a>
                                <div class="border-t border-zinc-700 my-1"></div>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-zinc-300 hover:bg-zinc-800 hover:text-white transition-colors text-left">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-2.5 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-zinc-300 hover:text-white border border-zinc-700 hover:border-zinc-500 rounded-lg transition-all">Masuk</a>
                    <a href="{{ route('register') }}" class="px-2.5 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold bg-red-600 hover:bg-red-500 text-white rounded-lg transition-all">Daftar</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Mobile Nav Drawer --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-zinc-800 bg-zinc-950/95 px-4 py-3 space-y-1">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-300 hover:text-white hover:bg-zinc-800">Toko</a>
        <a href="{{ route('home') }}?category=baju#products" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-300 hover:text-white hover:bg-zinc-800">Baju</a>
        <a href="{{ route('home') }}?category=aksesoris#products" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-300 hover:text-white hover:bg-zinc-800">Aksesoris</a>
        <a href="{{ route('home') }}?category=topi#products" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-300 hover:text-white hover:bg-zinc-800">Topi</a>
        <a href="{{ route('home') }}?category=tas#products" class="block px-3 py-2 rounded-lg text-sm font-medium text-zinc-300 hover:text-white hover:bg-zinc-800">Tas</a>
        <a href="{{ route('orders.my') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-red-400 hover:text-red-300 hover:bg-zinc-800">Pesanan Saya</a>
    </div>
</nav>

{{-- Flash Messages --}}
@if(session('success') || session('error'))
<div id="flash-msg" class="fixed top-20 left-4 right-4 sm:left-auto sm:right-4 z-50 sm:max-w-sm sm:w-full">
    @if(session('success'))
        <div class="flex items-start gap-3 bg-zinc-900 border border-green-700/50 text-green-400 px-4 py-3 rounded-xl shadow-2xl">
            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="flex items-start gap-3 bg-zinc-900 border border-red-700/50 text-red-400 px-4 py-3 rounded-xl shadow-2xl">
            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif
</div>
<script>setTimeout(() => { const el = document.getElementById('flash-msg'); if(el) el.style.opacity=0; setTimeout(()=>{ if(el) el.remove(); }, 500); }, 4000);</script>
@endif

{{-- Main Content --}}
<main class="flex-1">
    @yield('content')
</main>

{{-- Footer --}}
<footer class="border-t border-zinc-800 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div>
                <div class="flex items-center gap-2.5 mb-4">
                    <img src="{{ asset('images/tamagh-logo.jpg') }}" alt="TAMAGH Logo" class="w-8 h-8 rounded-md object-cover border border-zinc-700">
                    <span class="font-brand font-bold text-base">TAMAGH MERCH</span>
                </div>
                <p class="text-zinc-500 text-sm leading-relaxed">Official merchandise store untuk para pendengar setia musik underground Indonesia.</p>
            </div>
            <div>
                <h4 class="font-semibold text-zinc-300 mb-4 text-sm uppercase tracking-wider">Kategori</h4>
                <ul class="space-y-2.5 text-sm text-zinc-500">
                    <li><a href="{{ route('home') }}?category=baju" class="hover:text-white transition-colors">Baju</a></li>
                    <li><a href="{{ route('home') }}?category=aksesoris" class="hover:text-white transition-colors">Aksesoris</a></li>
                    <li><a href="{{ route('home') }}?category=topi" class="hover:text-white transition-colors">Topi</a></li>
                    <li><a href="{{ route('home') }}?category=tas" class="hover:text-white transition-colors">Tas</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-zinc-300 mb-4 text-sm uppercase tracking-wider">Info</h4>
                <ul class="space-y-2.5 text-sm text-zinc-500">
                    <li>Pengiriman ke seluruh Indonesia</li>
                    <li>Customer service: info@tamagh.id</li>
                    <li>IG: @tamaghofficial</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-zinc-800 mt-10 pt-6 text-center text-zinc-600 text-xs">
            &copy; {{ date('Y') }} TAMAGH MERCH. Built with Laravel &amp; Tailwind CSS.
        </div>
    </div>
</footer>

</body>
</html>

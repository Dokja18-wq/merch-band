@extends('layouts.app')
@section('title', 'Toko Merch')

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden bg-gradient-to-br from-zinc-950 via-zinc-900 to-zinc-950 border-b border-zinc-800">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-20 left-1/4 w-72 h-72 bg-red-600 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-1/4 w-96 h-96 bg-red-900 rounded-full blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

            {{-- Kiri: Teks Rata Kiri --}}
            <div class="lg:col-span-7 text-left">
                <h1 class="font-brand font-bold text-4xl sm:text-5xl md:text-6xl text-white mb-3 leading-tight">
                    TAMAGH OFFICIAL<br><span class="text-red-500">MERCH STORE</span>
                </h1>
                <p class="font-brand italic tracking-widest text-zinc-300 text-sm sm:text-base font-semibold mb-5">
                    "Your Music, Your Identity"
                </p>
                <p class="text-zinc-400 text-base md:text-lg max-w-xl mb-8">Koleksi eksklusif merchandise band pilihan Indonesia. Kaos, hoodie, topi, tas, dan aksesoris berkualitas tinggi.</p>
                <div class="flex flex-wrap gap-4">
                    <a href="#products" class="px-8 py-3.5 bg-red-600 hover:bg-red-500 text-white font-semibold rounded-xl transition-all transform hover:-translate-y-0.5 shadow-lg shadow-red-900/40">Belanja Sekarang</a>
                    @guest
                        <a href="{{ route('login') }}" class="px-8 py-3.5 border border-zinc-600 hover:border-zinc-400 text-zinc-300 hover:text-white font-semibold rounded-xl transition-all">Masuk / Daftar</a>
                    @endguest
                </div>
            </div>

            {{-- Kanan: 1 Produk Unggulan Berganti-ganti --}}
            @if($featured->count())
            <div class="lg:col-span-5">
                <div class="bg-zinc-900/90 border border-zinc-800 rounded-2xl p-4 shadow-2xl">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-red-500 text-sm">★</span>
                            <span class="font-brand font-bold text-xs uppercase tracking-widest text-zinc-300">Produk Unggulan</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="prevFeatured()" aria-label="Sebelumnya" class="w-8 h-8 rounded-full bg-zinc-800 hover:bg-red-600 border border-zinc-700 hover:border-red-500 text-zinc-300 hover:text-white flex items-center justify-center transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" onclick="nextFeatured()" aria-label="Berikutnya" class="w-8 h-8 rounded-full bg-zinc-800 hover:bg-red-600 border border-zinc-700 hover:border-red-500 text-zinc-300 hover:text-white flex items-center justify-center transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>

                    <div id="hero-featured-slider" class="relative">
                        @foreach($featured as $idx => $p)
                        <a href="{{ route('product.show', $p->slug) }}" data-slide="{{ $idx }}" class="hero-slide {{ $idx === 0 ? 'block' : 'hidden' }} group">
                            <div class="aspect-square max-h-72 w-full overflow-hidden rounded-xl bg-zinc-800 relative">
                                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-3 left-3 bg-red-600/95 text-white text-xs font-bold px-2.5 py-1 rounded-full">★ Featured</span>
                            </div>
                            <div class="pt-3 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-zinc-500 text-xs uppercase tracking-wider truncate">{{ $p->band_name }}</p>
                                    <p class="text-base font-semibold text-zinc-100 truncate group-hover:text-red-400 transition-colors">{{ $p->name }}</p>
                                </div>
                                <p class="text-red-400 text-base font-bold flex-shrink-0">{{ $p->formatted_price }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                <script>
                    (function() {
                        const slides = document.querySelectorAll('#hero-featured-slider .hero-slide');
                        if (slides.length <= 1) return;
                        let current = 0;
                        let timer;

                        function showSlide(index) {
                            slides[current].classList.add('hidden');
                            slides[current].classList.remove('block');
                            current = (index + slides.length) % slides.length;
                            slides[current].classList.remove('hidden');
                            slides[current].classList.add('block');
                        }

                        window.nextFeatured = function() {
                            showSlide(current + 1);
                            resetTimer();
                        };
                        window.prevFeatured = function() {
                            showSlide(current - 1);
                            resetTimer();
                        };

                        function resetTimer() {
                            clearInterval(timer);
                            timer = setInterval(() => showSlide(current + 1), 3500);
                        }

                        resetTimer();
                    })();
                </script>
            </div>
            @endif

        </div>
    </div>
</section>

{{-- CATEGORY PILLS --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-wrap gap-3 items-center">
        <a href="{{ route('home') }}#products" class="px-5 py-2.5 rounded-full font-semibold text-sm transition-all {{ !request('category') ? 'bg-red-600 text-white' : 'bg-zinc-800 text-zinc-300 hover:bg-zinc-700' }}">Semua</a>
        @foreach($categories as $cat)
            <a href="{{ route('home') }}?category={{ $cat->slug }}#products" class="px-5 py-2.5 rounded-full font-semibold text-sm transition-all {{ request('category') === $cat->slug ? 'bg-red-600 text-white' : 'bg-zinc-800 text-zinc-300 hover:bg-zinc-700' }}">
                {{ $cat->name }}
                <span class="ml-1 text-xs opacity-60">({{ $cat->products_count }})</span>
            </a>
        @endforeach
    </div>
</section>

{{-- LATEST 4 PRODUCTS (only on first page, no filters) --}}
@if(!request('category') && !request('search') && !request('page') && $latestProducts->count())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-brand font-bold text-2xl">Produk <span class="text-red-500">Terbaru</span></h2>
        <div class="h-px flex-1 bg-zinc-800 mx-6"></div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        @foreach($latestProducts as $p)
        <a href="{{ route('product.show', $p->slug) }}" class="product-card group relative bg-zinc-900 rounded-xl overflow-hidden border border-zinc-800 hover:border-red-700/60 transition-all">
            <div class="aspect-square overflow-hidden bg-zinc-800 relative">
                <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="product-img w-full h-full object-cover">
                <span class="absolute top-2 left-2 bg-zinc-950/80 text-zinc-200 text-[10px] font-bold px-2 py-0.5 rounded-full border border-zinc-700">NEW</span>
            </div>
            <div class="p-3.5">
                <p class="text-zinc-500 text-xs mb-0.5">{{ $p->band_name }}</p>
                <p class="text-sm font-semibold truncate group-hover:text-red-400 transition-colors">{{ $p->name }}</p>
                <p class="text-red-400 text-sm font-bold mt-1">{{ $p->formatted_price }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

{{-- PRODUCTS --}}
<section id="products" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    {{-- Search + Sort bar --}}
    <form method="GET" action="{{ route('home') }}#products" class="flex flex-col sm:flex-row gap-3 mb-8">
        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
        <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk, band..." class="w-full pl-10 pr-4 py-2.5 bg-zinc-900 border border-zinc-700 rounded-xl text-sm focus:outline-none focus:border-red-600 text-zinc-100 placeholder-zinc-500 transition-colors">
        </div>
        <select name="sort" onchange="this.form.submit()" class="px-4 py-2.5 bg-zinc-900 border border-zinc-700 rounded-xl text-sm text-zinc-300 focus:outline-none focus:border-red-600 transition-colors">
            <option value="">Urutkan: Featured</option>
            <option value="newest" {{ request('sort')=='newest'?'selected':'' }}>Terbaru</option>
            <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Harga: Terendah</option>
            <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Harga: Tertinggi</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-sm font-medium rounded-xl transition-colors">Cari</button>
    </form>

    <div class="flex items-center justify-between mb-6">
        <h2 class="font-brand font-bold text-xl">
            @if(request('category'))
                {{ $categories->firstWhere('slug', request('category'))?->name ?? 'Produk' }}
            @elseif(request('search'))
                Hasil: "{{ request('search') }}"
            @else
                Semua Produk
            @endif
            <span class="text-zinc-500 font-normal text-sm ml-2">({{ $products->total() }} item)</span>
        </h2>
    </div>

    @if($products->count())
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @foreach($products as $product)
        <a href="{{ route('product.show', $product->slug) }}" class="product-card group bg-zinc-900 rounded-2xl overflow-hidden border border-zinc-800 hover:border-red-700/60 transition-all shadow hover:shadow-red-900/20 hover:shadow-lg">
            <div class="relative overflow-hidden bg-zinc-800 aspect-square">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-img w-full h-full object-cover">
                @if(!$product->in_stock)
                    <div class="absolute inset-0 bg-zinc-950/70 flex items-center justify-center">
                        <span class="bg-zinc-800 text-zinc-400 text-xs font-semibold px-3 py-1.5 rounded-full border border-zinc-700">HABIS</span>
                    </div>
                @elseif($product->stock <= 5)
                    <div class="absolute top-2 right-2">
                        <span class="badge-stock-low bg-amber-900/80 text-amber-400 text-xs font-semibold px-2 py-1 rounded-full">Stok Tipis</span>
                    </div>
                @endif
                @if($product->is_featured)
                    <div class="absolute top-2 left-2">
                        <span class="bg-red-600/90 text-white text-xs font-bold px-2 py-1 rounded-full">★ Featured</span>
                    </div>
                @endif
            </div>
            <div class="p-4">
                <p class="text-zinc-500 text-xs font-medium uppercase tracking-wider mb-1">{{ $product->band_name }}</p>
                <h3 class="font-semibold text-sm leading-snug mb-2 group-hover:text-red-400 transition-colors line-clamp-2">{{ $product->name }}</h3>
                <div class="flex items-center justify-between mt-2">
                    <span class="text-red-400 font-bold text-base">{{ $product->formatted_price }}</span>
                    <span class="text-xs {{ $product->in_stock ? 'text-green-500' : 'text-zinc-600' }}">
                        {{ $product->in_stock ? '● Tersedia' : '● Habis' }}
                    </span>
                </div>
                @if($product->sizes && count($product->sizes) > 1)
                    <div class="flex gap-1 mt-2 flex-wrap">
                        @foreach($product->sizes as $sz)
                            <span class="text-xs bg-zinc-800 border border-zinc-700 text-zinc-400 px-1.5 py-0.5 rounded">{{ $sz }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </a>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
    <div class="mt-10 flex justify-center">
        {{ $products->links('vendor.pagination.tailwind') }}
    </div>
    @endif

    @else
    <div class="text-center py-24">
        <svg class="w-16 h-16 text-zinc-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-zinc-500 text-lg font-medium">Produk tidak ditemukan</p>
        <a href="{{ route('home') }}" class="mt-4 inline-block text-red-400 hover:text-red-300 text-sm transition-colors">← Lihat semua produk</a>
    </div>
    @endif
</section>

@endsection

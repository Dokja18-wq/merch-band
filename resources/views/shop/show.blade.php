@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="text-sm text-zinc-500 mb-8 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-white transition-colors">Toko</a>
        <span>/</span>
        <a href="{{ route('home') }}?category={{ $product->category->slug }}" class="hover:text-white transition-colors">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-zinc-300 truncate max-w-xs">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

        {{-- Product Preview --}}
        <div class="lg:sticky lg:top-24">
            <div class="relative bg-zinc-900 rounded-3xl overflow-hidden border border-zinc-800 aspect-square flex items-center justify-center p-4 sm:p-6 group">
                <div id="product-slider" class="w-full h-full relative overflow-hidden flex items-center justify-center">
                    @foreach($product->all_images as $idx => $img)
                    <div class="product-slide w-full h-full {{ $idx === 0 ? 'block' : 'hidden' }} flex items-center justify-center transition-all duration-300">
                        <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-full object-contain drop-shadow-2xl">
                    </div>
                    @endforeach
                </div>

                @if(count($product->all_images) > 1)
                {{-- Navigasi Tombol Geser --}}
                <button type="button" onclick="changeSlide(-1)" aria-label="Foto Sebelumnya" class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-zinc-950/75 hover:bg-red-600 text-white border border-zinc-700/60 flex items-center justify-center transition-all opacity-80 lg:opacity-0 lg:group-hover:opacity-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" onclick="changeSlide(1)" aria-label="Foto Selanjutnya" class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-zinc-950/75 hover:bg-red-600 text-white border border-zinc-700/60 flex items-center justify-center transition-all opacity-80 lg:opacity-0 lg:group-hover:opacity-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>

                {{-- Indikator Slide / Dots --}}
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2 bg-zinc-950/60 px-3 py-1.5 rounded-full border border-zinc-800">
                    @foreach($product->all_images as $idx => $img)
                    <button type="button" onclick="goToSlide({{ $idx }})" class="slide-dot w-2.5 h-2.5 rounded-full transition-all {{ $idx === 0 ? 'bg-red-500 w-5' : 'bg-zinc-600 hover:bg-zinc-400' }}"></button>
                    @endforeach
                </div>
                @endif
            </div>

            @if(count($product->all_images) > 1)
            {{-- Thumbnails --}}
            <div class="flex gap-3 mt-4 justify-center">
                @foreach($product->all_images as $idx => $img)
                <button type="button" onclick="goToSlide({{ $idx }})" class="thumb-btn w-16 h-16 rounded-xl overflow-hidden border-2 transition-all p-1 bg-zinc-900 {{ $idx === 0 ? 'border-red-500' : 'border-zinc-800 opacity-60 hover:opacity-100' }}">
                    <img src="{{ $img }}" alt="" class="w-full h-full object-cover rounded-lg">
                </button>
                @endforeach
            </div>

            <script>
                (function() {
                    const slides = document.querySelectorAll('#product-slider .product-slide');
                    const dots = document.querySelectorAll('.slide-dot');
                    const thumbs = document.querySelectorAll('.thumb-btn');
                    let current = 0;

                    window.goToSlide = function(index) {
                        slides[current].classList.add('hidden');
                        slides[current].classList.remove('block');
                        if (dots.length) {
                            dots[current].classList.remove('bg-red-500', 'w-5');
                            dots[current].classList.add('bg-zinc-600');
                        }
                        if (thumbs.length) {
                            thumbs[current].classList.remove('border-red-500');
                            thumbs[current].classList.add('border-zinc-800', 'opacity-60');
                        }

                        current = (index + slides.length) % slides.length;

                        slides[current].classList.remove('hidden');
                        slides[current].classList.add('block');
                        if (dots.length) {
                            dots[current].classList.add('bg-red-500', 'w-5');
                            dots[current].classList.remove('bg-zinc-600');
                        }
                        if (thumbs.length) {
                            thumbs[current].classList.add('border-red-500');
                            thumbs[current].classList.remove('border-zinc-800', 'opacity-60');
                        }
                    };

                    window.changeSlide = function(step) {
                        goToSlide(current + step);
                    };

                    // Gesture swipe support
                    let startX = 0;
                    const slider = document.getElementById('product-slider');
                    slider.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
                    slider.addEventListener('touchend', e => {
                        const diff = e.changedTouches[0].clientX - startX;
                        if (Math.abs(diff) > 40) {
                            changeSlide(diff > 0 ? -1 : 1);
                        }
                    }, { passive: true });
                })();
            </script>
            @endif
        </div>

        {{-- Product Info --}}
        <div>
            <div class="inline-flex items-center gap-2 bg-zinc-800 text-zinc-400 text-xs font-semibold px-3 py-1.5 rounded-full mb-4 uppercase tracking-wider">
                {{ $product->category->name }}
            </div>

            <p class="text-red-500 font-semibold text-sm mb-2 uppercase tracking-widest">{{ $product->band_name }}</p>
            <h1 class="font-brand font-bold text-3xl md:text-4xl text-white mb-4 leading-tight">{{ $product->name }}</h1>

            <div class="flex items-center gap-4 mb-6">
                <span class="text-3xl font-bold text-red-400">{{ $product->formatted_price }}</span>
                @if($product->in_stock)
                    @if($product->stock <= 5)
                        <span class="badge-stock-low inline-flex items-center gap-1.5 bg-amber-900/40 border border-amber-700/50 text-amber-400 text-xs font-semibold px-3 py-1.5 rounded-full">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            Stok Menipis – Sisa {{ $product->stock }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 bg-green-900/40 border border-green-700/50 text-green-400 text-xs font-semibold px-3 py-1.5 rounded-full">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                            Tersedia ({{ $product->stock }} pcs)
                        </span>
                    @endif
                @else
                    <span class="inline-flex items-center gap-1.5 bg-zinc-800 border border-zinc-700 text-zinc-500 text-xs font-semibold px-3 py-1.5 rounded-full">
                        <span class="w-1.5 h-1.5 bg-zinc-600 rounded-full"></span>
                        Stok Habis
                    </span>
                @endif
            </div>

            <p class="text-zinc-400 leading-relaxed mb-8">{{ $product->description }}</p>

            @if($product->in_stock)
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                {{-- Size picker --}}
                @if($product->sizes && count($product->sizes) > 0 && $product->sizes[0] !== 'All Size')
                <div class="mb-5">
                    <label class="block text-sm font-semibold text-zinc-300 mb-3">Pilih Ukuran</label>
                    <div class="flex gap-2 flex-wrap">
                        @foreach($product->sizes as $sz)
                        <label class="cursor-pointer">
                            <input type="radio" name="size" value="{{ $sz }}" class="sr-only peer" {{ $loop->first ? 'required' : '' }}>
                            <span class="w-12 h-12 flex items-center justify-center rounded-xl border-2 border-zinc-700 peer-checked:border-red-500 peer-checked:bg-red-900/20 peer-checked:text-red-400 font-semibold text-sm text-zinc-400 hover:border-zinc-500 transition-all">{{ $sz }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @else
                    <input type="hidden" name="size" value="All Size">
                @endif

                {{-- Quantity --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-zinc-300 mb-3">Jumlah</label>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="const q=document.getElementById('qty');if(q.value>1)q.value=parseInt(q.value)-1" class="w-10 h-10 bg-zinc-800 hover:bg-zinc-700 rounded-lg font-bold text-lg transition-colors flex items-center justify-center">−</button>
                        <input type="number" id="qty" name="quantity" value="1" min="1" max="{{ min(10, $product->stock) }}" class="w-16 text-center bg-zinc-900 border border-zinc-700 rounded-lg py-2 text-sm focus:outline-none focus:border-red-600">
                        <button type="button" onclick="const q=document.getElementById('qty');if(q.value<{{ min(10,$product->stock) }})q.value=parseInt(q.value)+1" class="w-10 h-10 bg-zinc-800 hover:bg-zinc-700 rounded-lg font-bold text-lg transition-colors flex items-center justify-center">+</button>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="flex-1 py-3.5 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl transition-all transform hover:-translate-y-0.5 shadow-lg shadow-red-900/40 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Tambah ke Keranjang
                    </button>
                </div>
            </form>
            @else
            <div class="py-3.5 bg-zinc-800 text-zinc-500 font-bold rounded-xl text-center border border-zinc-700">
                Stok Habis
            </div>
            @endif

            {{-- Info blocks --}}
            <div class="grid grid-cols-3 gap-3 mt-8">
                <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-3 text-center">
                    <svg class="w-5 h-5 mx-auto mb-1.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    <p class="text-zinc-500 text-xs">Pengiriman seluruh Indonesia</p>
                </div>
                <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-3 text-center">
                    <svg class="w-5 h-5 mx-auto mb-1.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <p class="text-zinc-500 text-xs">Produk resmi & bergaransi</p>
                </div>
                <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-3 text-center">
                    <svg class="w-5 h-5 mx-auto mb-1.5 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <p class="text-zinc-500 text-xs">Bayar saat diterima (COD)</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($related->count())
    <div class="mt-20">
        <h2 class="font-brand font-bold text-2xl mb-6">Produk <span class="text-red-500">Serupa</span></h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
            @foreach($related as $rel)
            <a href="{{ route('product.show', $rel->slug) }}" class="product-card group bg-zinc-900 rounded-2xl overflow-hidden border border-zinc-800 hover:border-red-700/60 transition-all">
                <div class="aspect-square overflow-hidden bg-zinc-800">
                    <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" class="product-img w-full h-full object-cover">
                </div>
                <div class="p-4">
                    <p class="text-zinc-500 text-xs mb-1">{{ $rel->band_name }}</p>
                    <h3 class="font-semibold text-sm line-clamp-2 group-hover:text-red-400 transition-colors">{{ $rel->name }}</h3>
                    <p class="text-red-400 font-bold text-sm mt-2">{{ $rel->formatted_price }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

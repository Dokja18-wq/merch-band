@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="font-brand font-bold text-3xl mb-8">Keranjang <span class="text-red-500">Belanja</span></h1>

    @if(empty($cart))
    <div class="text-center py-24">
        <svg class="w-20 h-20 text-zinc-700 mx-auto mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
        <h2 class="text-xl font-semibold text-zinc-400 mb-3">Keranjang kamu kosong</h2>
        <p class="text-zinc-600 text-sm mb-8">Yuk, tambahkan produk dari toko kami</p>
        <a href="{{ route('home') }}" class="inline-block px-8 py-3 bg-red-600 hover:bg-red-500 text-white font-semibold rounded-xl transition-all">
            Mulai Belanja
        </a>
    </div>
    @else
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart as $key => $item)
            <div class="flex gap-4 bg-zinc-900 border border-zinc-800 rounded-2xl p-4 items-start">
                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 rounded-xl object-cover bg-zinc-800 flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <p class="text-zinc-500 text-xs mb-0.5">{{ $item['band_name'] }}</p>
                    <h3 class="font-semibold text-sm leading-snug mb-1 truncate">{{ $item['name'] }}</h3>
                    @if($item['size'] && $item['size'] !== 'All Size')
                        <span class="inline-block bg-zinc-800 border border-zinc-700 text-zinc-400 text-xs px-2 py-0.5 rounded mb-2">Size: {{ $item['size'] }}</span>
                    @endif
                    <div class="flex items-center justify-between mt-2">
                        <div>
                            <p class="text-xs text-zinc-500">{{ 'Rp ' . number_format($item['price'], 0, ',', '.') }} × {{ $item['quantity'] }}</p>
                            <p class="text-red-400 font-bold">{{ 'Rp ' . number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</p>
                        </div>
                        <form method="POST" action="{{ route('cart.remove', $key) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-zinc-500 hover:text-red-400 hover:bg-zinc-800 rounded-lg transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="flex justify-end">
                <form method="POST" action="{{ route('cart.clear') }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-sm text-zinc-500 hover:text-red-400 transition-colors flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Kosongkan keranjang
                    </button>
                </form>
            </div>
        </div>

        {{-- Summary --}}
        <div class="lg:col-span-1">
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 lg:sticky lg:top-24">
                <h2 class="font-bold text-lg mb-5">Ringkasan Pesanan</h2>
                <div class="space-y-3 mb-5">
                    <div class="flex justify-between text-sm text-zinc-400">
                        <span>Subtotal ({{ collect($cart)->sum('quantity') }} item)</span>
                        <span>{{ 'Rp ' . number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-zinc-400">
                        <span>Ongkos kirim</span>
                        <span class="text-green-400">Gratis</span>
                    </div>
                    <div class="border-t border-zinc-700 pt-3 flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span class="text-red-400">{{ 'Rp ' . number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout') }}" class="block w-full text-center py-3.5 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl transition-all transform hover:-translate-y-0.5 shadow-lg shadow-red-900/40 mb-3">
                    Lanjut Checkout →
                </a>
                <a href="{{ route('home') }}" class="block w-full text-center py-3 border border-zinc-700 hover:border-zinc-500 text-zinc-400 hover:text-white font-medium rounded-xl text-sm transition-all">
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

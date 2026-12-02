@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="font-brand font-bold text-3xl mb-8">Checkout</h1>

    @guest
    <div class="mb-6 bg-zinc-900 border border-amber-700/40 rounded-xl p-4 text-sm flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
        <div>
            <p class="text-amber-400 font-medium">Kamu berbelanja sebagai Tamu</p>
            <p class="text-zinc-500 mt-1">Daftar akun untuk melacak pesanan lebih mudah. <a href="{{ route('register') }}" class="text-red-400 hover:text-red-300">Daftar sekarang</a> atau lanjutkan di bawah.</p>
        </div>
    </div>
    @endguest

    <div class="grid lg:grid-cols-3 gap-8">
        {{-- Form --}}
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('checkout.submit') }}" class="space-y-5">
                @csrf
                <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
                    <h2 class="font-bold text-lg mb-5">Informasi Penerima</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-zinc-300 mb-2">Nama Lengkap *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required
                                class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                                placeholder="Nama penerima">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-zinc-300 mb-2">No. HP *</label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" required
                                class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                                placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-zinc-300 mb-2">Email *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" required
                                class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                                placeholder="email@example.com">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-zinc-300 mb-2">Alamat Pengiriman Lengkap *</label>
                            <textarea name="shipping_address" required rows="3"
                                class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors resize-none"
                                placeholder="Jl. Contoh No. 1, Kelurahan, Kecamatan, Kota, Provinsi, Kode Pos">{{ old('shipping_address') }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-zinc-300 mb-2">Catatan (opsional)</label>
                            <textarea name="notes" rows="2"
                                class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors resize-none"
                                placeholder="Contoh: Tolong jangan lipat, kirim pagi hari...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                @if($errors->any())
                <div class="bg-red-900/30 border border-red-700/40 text-red-400 px-4 py-3 rounded-xl text-sm">
                    <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
                </div>
                @endif

                <button type="submit" class="w-full py-4 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl transition-all transform hover:-translate-y-0.5 shadow-lg shadow-red-900/40 text-lg">
                    Konfirmasi Pesanan →
                </button>
                <p class="text-center text-zinc-600 text-xs">Pembayaran dilakukan saat barang diterima (COD)</p>
            </form>
        </div>

        {{-- Order Summary --}}
        <div>
            <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 lg:sticky lg:top-24">
                <h2 class="font-bold text-lg mb-5">Pesanan Kamu</h2>
                <div class="space-y-3 mb-5">
                    @foreach($cart as $item)
                    <div class="flex gap-3">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-12 h-12 rounded-lg object-cover bg-zinc-800 flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-zinc-400 leading-tight truncate">{{ $item['name'] }}</p>
                            @if($item['size'] && $item['size'] !== 'All Size')
                                <p class="text-xs text-zinc-600">{{ $item['size'] }} × {{ $item['quantity'] }}</p>
                            @else
                                <p class="text-xs text-zinc-600">× {{ $item['quantity'] }}</p>
                            @endif
                        </div>
                        <span class="text-sm font-semibold text-zinc-300 flex-shrink-0">{{ 'Rp ' . number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="border-t border-zinc-700 pt-4 space-y-2">
                    <div class="flex justify-between text-sm text-zinc-400"><span>Ongkir</span><span class="text-green-400">Gratis</span></div>
                    <div class="flex justify-between font-bold text-lg"><span>Total</span><span class="text-red-400">{{ 'Rp ' . number_format($total, 0, ',', '.') }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

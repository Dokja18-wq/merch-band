@extends('layouts.app')
@section('title', 'Pesanan Berhasil')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-16 text-center">
    <div class="w-20 h-20 bg-green-900/30 border-2 border-green-700/50 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-10 h-10 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>

    <h1 class="font-brand font-bold text-3xl text-white mb-2">Pesanan Berhasil!</h1>
    <p class="text-zinc-400 mb-8">Terima kasih telah berbelanja di NOISEWAVE MERCH 🤘</p>

    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 text-left mb-8">
        <div class="flex items-center justify-between mb-5 pb-4 border-b border-zinc-800">
            <h2 class="font-bold text-lg">Detail Pesanan</h2>
            <span class="font-mono text-red-400 font-bold text-sm bg-red-900/20 px-3 py-1 rounded-lg">{{ $order->order_number }}</span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-5 text-sm">
            <div>
                <p class="text-zinc-500 mb-1">Penerima</p>
                <p class="font-semibold">{{ $order->customer_name }}</p>
            </div>
            <div>
                <p class="text-zinc-500 mb-1">Kontak</p>
                <p class="font-semibold">{{ $order->customer_phone }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-zinc-500 mb-1">Alamat Pengiriman</p>
                <p class="font-semibold text-zinc-300">{{ $order->shipping_address }}</p>
            </div>
        </div>

        <div class="space-y-3 border-t border-zinc-800 pt-4">
            @foreach($order->items as $item)
            <div class="flex justify-between text-sm">
                <span class="text-zinc-400">{{ $item->product_name }} @if($item->size && $item->size !== 'All Size')({{ $item->size }})@endif × {{ $item->quantity }}</span>
                <span class="font-semibold">{{ 'Rp ' . number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="flex justify-between font-bold text-lg border-t border-zinc-700 pt-3 mt-2">
                <span>Total</span>
                <span class="text-red-400">{{ $order->formatted_total }}</span>
            </div>
        </div>

        @if($order->notes)
        <div class="mt-4 pt-4 border-t border-zinc-800">
            <p class="text-zinc-500 text-sm mb-1">Catatan:</p>
            <p class="text-zinc-400 text-sm">{{ $order->notes }}</p>
        </div>
        @endif
    </div>

    <div class="bg-amber-900/20 border border-amber-700/30 text-amber-400 rounded-xl px-5 py-4 text-sm mb-8">
        <p class="font-semibold mb-1">📦 Informasi Pembayaran</p>
        <p class="text-amber-500/80">Pembayaran dilakukan saat paket diterima (COD). Kami akan menghubungi kamu melalui nomor <strong>{{ $order->customer_phone }}</strong> untuk konfirmasi pesanan.</p>
    </div>

    <div class="flex gap-4 justify-center">
        <a href="{{ route('home') }}" class="px-6 py-3 bg-red-600 hover:bg-red-500 text-white font-semibold rounded-xl transition-all">Belanja Lagi</a>
        <a href="{{ route('home') }}" class="px-6 py-3 border border-zinc-700 hover:border-zinc-500 text-zinc-400 hover:text-white font-semibold rounded-xl transition-all">Kembali ke Toko</a>
    </div>
</div>
@endsection

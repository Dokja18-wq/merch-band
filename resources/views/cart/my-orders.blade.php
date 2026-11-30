@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="font-brand font-bold text-3xl">Pesanan <span class="text-red-500">Saya</span></h1>
            <p class="text-zinc-500 text-sm mt-1">Pantau riwayat pembelian dan status pengiriman pesanan kamu</p>
        </div>
        <a href="{{ route('home') }}" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 text-sm font-medium rounded-xl transition-colors">
            ← Kembali ke Toko
        </a>
    </div>

    @if($orders->isEmpty())
    <div class="text-center py-24 bg-zinc-900/50 border border-zinc-800 rounded-2xl">
        <svg class="w-16 h-16 text-zinc-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        <h2 class="text-xl font-semibold text-zinc-400 mb-2">Belum ada riwayat pesanan</h2>
        <p class="text-zinc-600 text-sm mb-6">Pesanan yang kamu buat akan muncul di sini beserta status terbarunya.</p>
        <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-red-600 hover:bg-red-500 text-white font-semibold rounded-xl transition-all">
            Mulai Belanja
        </a>
    </div>
    @else
    <div class="space-y-5">
        @foreach($orders as $order)
        @php
            $statusConfig = match($order->status) {
                'completed'  => ['label' => 'Selesai',    'class' => 'bg-green-900/40 text-green-400 border-green-700/40'],
                'processing' => ['label' => 'Diproses',   'class' => 'bg-blue-900/40 text-blue-400 border-blue-700/40'],
                'shipped'    => ['label' => 'Dikirim',    'class' => 'bg-purple-900/40 text-purple-400 border-purple-700/40'],
                'cancelled'  => ['label' => 'Dibatalkan', 'class' => 'bg-red-900/40 text-red-400 border-red-700/40'],
                default      => ['label' => 'Menunggu',   'class' => 'bg-amber-900/40 text-amber-400 border-amber-700/40'],
            };
        @endphp
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-800 flex flex-wrap items-center justify-between gap-3 bg-zinc-900/80">
                <div class="flex items-center gap-3">
                    <span class="font-mono text-sm text-red-400 font-bold">{{ $order->order_number }}</span>
                    <span class="text-xs text-zinc-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <span class="inline-flex items-center gap-1.5 border text-xs font-semibold px-3 py-1 rounded-full {{ $statusConfig['class'] }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                    {{ $statusConfig['label'] }} ({{ ucfirst($order->status) }})
                </span>
            </div>

            <div class="p-5 divide-y divide-zinc-800/70">
                @foreach($order->items as $item)
                <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($item->product)
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-lg object-cover bg-zinc-800 flex-shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-lg bg-zinc-800 flex-shrink-0"></div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-zinc-200 truncate">{{ $item->product_name }}</p>
                            <p class="text-xs text-zinc-500">
                                @if($item->size && $item->size !== 'All Size') Size: {{ $item->size }} • @endif
                                {{ 'Rp ' . number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}
                            </p>
                        </div>
                    </div>
                    <span class="text-sm font-semibold text-zinc-200 flex-shrink-0">{{ 'Rp ' . number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            <div class="px-5 py-3.5 bg-zinc-950/50 border-t border-zinc-800 flex flex-wrap items-center justify-between gap-3 text-sm">
                <div class="text-zinc-500 text-xs truncate max-w-md">
                    Dikirim ke: <span class="text-zinc-300">{{ $order->shipping_address }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-zinc-400">Total:</span>
                    <span class="font-bold text-base text-red-400">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($orders->hasPages())
    <div class="mt-8">
        {{ $orders->links() }}
    </div>
    @endif
    @endif
</div>
@endsection

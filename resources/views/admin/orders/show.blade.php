@extends('layouts.admin')
@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.orders.index') }}" class="p-2 text-zinc-500 hover:text-white hover:bg-zinc-800 rounded-lg transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h2 class="font-semibold text-zinc-100">{{ $order->order_number }}</h2>
            <p class="text-zinc-500 text-xs">{{ $order->created_at->format('d F Y, H:i') }}</p>
        </div>
    </div>

    {{-- Update Status --}}
    @php
    $statusColor = match($order->status) {
        'completed' => 'bg-green-900/40 text-green-400 border-green-700/30',
        'processing' => 'bg-blue-900/40 text-blue-400 border-blue-700/30',
        'shipped' => 'bg-purple-900/40 text-purple-400 border-purple-700/30',
        'cancelled' => 'bg-red-900/40 text-red-400 border-red-700/30',
        default => 'bg-amber-900/40 text-amber-400 border-amber-700/30',
    };
    @endphp
    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5 mb-5">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <span class="text-sm text-zinc-400">Status:</span>
                <span class="inline-block border text-sm font-semibold px-3 py-1 rounded-full {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
            </div>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex items-center gap-3">
                @csrf @method('PATCH')
                <select name="status" class="px-3 py-2 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-300 focus:outline-none focus:border-red-600">
                    @foreach(['pending','processing','shipped','completed','cancelled'] as $st)
                        <option value="{{ $st }}" {{ $order->status == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-semibold rounded-xl transition-all">Update</button>
            </form>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-5 mb-5">
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
            <h3 class="font-semibold text-zinc-300 text-sm mb-3">Informasi Pelanggan</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex gap-2"><dt class="text-zinc-500 w-20 flex-shrink-0">Nama:</dt><dd class="text-zinc-200 font-medium">{{ $order->customer_name }}</dd></div>
                <div class="flex gap-2"><dt class="text-zinc-500 w-20 flex-shrink-0">Email:</dt><dd class="text-zinc-200">{{ $order->customer_email }}</dd></div>
                <div class="flex gap-2"><dt class="text-zinc-500 w-20 flex-shrink-0">HP:</dt><dd class="text-zinc-200">{{ $order->customer_phone }}</dd></div>
                <div class="flex gap-2"><dt class="text-zinc-500 w-20 flex-shrink-0">Tipe:</dt><dd>{{ $order->is_guest ? '<span class="text-amber-400">Tamu</span>' : '<span class="text-green-400">Member</span>' }}</dd></div>
            </dl>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
            <h3 class="font-semibold text-zinc-300 text-sm mb-3">Alamat Pengiriman</h3>
            <p class="text-zinc-400 text-sm leading-relaxed">{{ $order->shipping_address }}</p>
            @if($order->notes)
            <div class="mt-3 pt-3 border-t border-zinc-800">
                <p class="text-zinc-500 text-xs mb-1">Catatan:</p>
                <p class="text-zinc-400 text-sm">{{ $order->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-800"><h3 class="font-semibold text-zinc-300 text-sm">Item Pesanan</h3></div>
        <div class="divide-y divide-zinc-800">
            @foreach($order->items as $item)
            <div class="px-5 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    @if($item->product)
                        <img src="{{ $item->product->image_url }}" alt="" class="w-12 h-12 rounded-lg object-cover bg-zinc-800 flex-shrink-0">
                    @else
                        <div class="w-12 h-12 rounded-lg bg-zinc-800 flex-shrink-0"></div>
                    @endif
                    <div class="min-w-0">
                        <p class="font-medium text-zinc-200 text-sm truncate">{{ $item->product_name }}</p>
                        @if($item->size && $item->size !== 'All Size')
                            <p class="text-xs text-zinc-500">Size: {{ $item->size }}</p>
                        @endif
                    </div>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-sm text-zinc-400">{{ 'Rp ' . number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}</p>
                    <p class="font-semibold text-zinc-200">{{ 'Rp ' . number_format($item->subtotal, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="px-5 py-4 border-t border-zinc-800 flex justify-between items-center">
            <span class="font-semibold text-zinc-300">Total Pembayaran</span>
            <span class="font-bold text-xl text-red-400">{{ $order->formatted_total }}</span>
        </div>
    </div>
</div>
@endsection

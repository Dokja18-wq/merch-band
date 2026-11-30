@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
{{-- Stats Grid --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    @php
    $statCards = [
        ['label' => 'Total Produk',  'value' => $stats['products'],  'color' => 'blue',   'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16'],
        ['label' => 'Total Pesanan', 'value' => $stats['orders'],    'color' => 'purple', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['label' => 'Customer',      'value' => $stats['customers'], 'color' => 'green',  'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
        ['label' => 'Pending',       'value' => $stats['pending'],   'color' => 'amber',  'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['label' => 'Stok Tipis',    'value' => $stats['low_stock'], 'color' => 'red',    'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
        ['label' => 'Revenue',       'value' => 'Rp ' . number_format($stats['revenue'], 0, ',', '.'), 'color' => 'emerald', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
    ];
    $colorMap = [
        'blue' => 'bg-blue-900/30 border-blue-700/30 text-blue-400',
        'purple' => 'bg-purple-900/30 border-purple-700/30 text-purple-400',
        'green' => 'bg-green-900/30 border-green-700/30 text-green-400',
        'amber' => 'bg-amber-900/30 border-amber-700/30 text-amber-400',
        'red' => 'bg-red-900/30 border-red-700/30 text-red-400',
        'emerald' => 'bg-emerald-900/30 border-emerald-700/30 text-emerald-400',
    ];
    @endphp
    @foreach($statCards as $card)
    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5">
        <div class="{{ $colorMap[$card['color']] }} border w-10 h-10 rounded-xl flex items-center justify-center mb-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/></svg>
        </div>
        <p class="text-zinc-500 text-xs mb-1">{{ $card['label'] }}</p>
        <p class="font-bold text-lg text-white leading-tight">{{ $card['value'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Recent Orders --}}
    <div class="lg:col-span-2 bg-zinc-900 border border-zinc-800 rounded-2xl">
        <div class="p-5 border-b border-zinc-800 flex items-center justify-between">
            <h2 class="font-semibold text-zinc-100">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-red-400 hover:text-red-300 transition-colors">Lihat semua →</a>
        </div>
        <div class="divide-y divide-zinc-800">
            @forelse($recent_orders as $order)
            <div class="px-5 py-3.5 flex items-center justify-between gap-4">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="font-mono text-xs text-red-400 font-semibold">{{ $order->order_number }}</span>
                        @php
                        $statusColor = match($order->status) {
                            'completed' => 'bg-green-900/40 text-green-400',
                            'processing', 'shipped' => 'bg-blue-900/40 text-blue-400',
                            'cancelled' => 'bg-red-900/40 text-red-400',
                            default => 'bg-amber-900/40 text-amber-400',
                        };
                        @endphp
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
                    </div>
                    <p class="text-sm text-zinc-300 truncate">{{ $order->customer_name }}</p>
                    <p class="text-xs text-zinc-600">{{ $order->created_at->diffForHumans() }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="font-semibold text-sm">{{ $order->formatted_total }}</p>
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs text-zinc-500 hover:text-zinc-300 transition-colors">Detail →</a>
                </div>
            </div>
            @empty
            <div class="px-5 py-10 text-center text-zinc-600">Belum ada pesanan</div>
            @endforelse
        </div>
    </div>

    {{-- Low Stock --}}
    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl">
        <div class="p-5 border-b border-zinc-800 flex items-center justify-between">
            <h2 class="font-semibold text-zinc-100">Stok Menipis</h2>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-red-400 hover:text-red-300 transition-colors">Kelola →</a>
        </div>
        <div class="divide-y divide-zinc-800">
            @forelse($low_stock_items as $item)
            <div class="px-5 py-3.5">
                <p class="text-sm font-medium text-zinc-300 truncate">{{ $item->name }}</p>
                <div class="flex items-center justify-between mt-1">
                    <span class="text-xs text-zinc-500">{{ $item->category->name }}</span>
                    <span class="text-xs font-bold {{ $item->stock == 0 ? 'text-red-500' : 'text-amber-400' }}">
                        {{ $item->stock == 0 ? 'HABIS' : "Sisa {$item->stock}" }}
                    </span>
                </div>
            </div>
            @empty
            <div class="px-5 py-10 text-center text-zinc-600 text-sm">Semua stok aman ✓</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

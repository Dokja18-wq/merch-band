@extends('layouts.admin')
@section('title', 'Kelola Pesanan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="font-semibold text-zinc-100">Semua Pesanan</h2>
        <p class="text-zinc-500 text-sm">{{ $orders->total() }} pesanan total</p>
    </div>
</div>

<form method="GET" class="flex gap-3 mb-5">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. pesanan atau nama..." class="flex-1 px-4 py-2.5 bg-zinc-900 border border-zinc-700 rounded-xl text-sm focus:outline-none focus:border-red-600 text-zinc-100 placeholder-zinc-500">
    <select name="status" class="px-4 py-2.5 bg-zinc-900 border border-zinc-700 rounded-xl text-sm text-zinc-300 focus:outline-none focus:border-red-600">
        <option value="">Semua Status</option>
        @foreach(['pending','processing','shipped','completed','cancelled'] as $st)
            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-sm font-medium rounded-xl transition-colors">Filter</button>
    @if(request('search') || request('status'))
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-400 text-sm font-medium rounded-xl transition-colors">Reset</a>
    @endif
</form>

<div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-x-auto">
    <table class="w-full text-sm min-w-[680px]">
        <thead>
            <tr class="border-b border-zinc-800 text-zinc-500 text-xs uppercase tracking-wider">
                <th class="text-left px-5 py-3.5 font-medium">No. Pesanan</th>
                <th class="text-left px-5 py-3.5 font-medium">Pelanggan</th>
                <th class="text-left px-5 py-3.5 font-medium">Item</th>
                <th class="text-left px-5 py-3.5 font-medium">Total</th>
                <th class="text-left px-5 py-3.5 font-medium">Status</th>
                <th class="text-left px-5 py-3.5 font-medium">Tanggal</th>
                <th class="text-right px-5 py-3.5 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse($orders as $order)
            @php
            $statusColor = match($order->status) {
                'completed' => 'bg-green-900/40 text-green-400 border-green-700/30',
                'processing' => 'bg-blue-900/40 text-blue-400 border-blue-700/30',
                'shipped' => 'bg-purple-900/40 text-purple-400 border-purple-700/30',
                'cancelled' => 'bg-red-900/40 text-red-400 border-red-700/30',
                default => 'bg-amber-900/40 text-amber-400 border-amber-700/30',
            };
            @endphp
            <tr class="hover:bg-zinc-800/50 transition-colors">
                <td class="px-5 py-4">
                    <span class="font-mono text-xs text-red-400 font-semibold">{{ $order->order_number }}</span>
                    @if($order->is_guest)<span class="ml-1 text-xs bg-zinc-800 text-zinc-500 px-1.5 py-0.5 rounded">Tamu</span>@endif
                </td>
                <td class="px-5 py-4">
                    <p class="font-medium text-zinc-200">{{ $order->customer_name }}</p>
                    <p class="text-zinc-600 text-xs">{{ $order->customer_email }}</p>
                </td>
                <td class="px-5 py-4 text-zinc-400">{{ $order->items->count() }} item</td>
                <td class="px-5 py-4 font-semibold text-zinc-200">{{ $order->formatted_total }}</td>
                <td class="px-5 py-4">
                    <span class="inline-block border text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
                </td>
                <td class="px-5 py-4 text-zinc-500 text-xs">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-5 py-4 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}" class="p-2 text-zinc-400 hover:text-blue-400 hover:bg-zinc-800 rounded-lg transition-all inline-flex">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-5 py-12 text-center text-zinc-600">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($orders->hasPages())
    <div class="px-5 py-4 border-t border-zinc-800">{{ $orders->links() }}</div>
    @endif
</div>
@endsection

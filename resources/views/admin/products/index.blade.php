@extends('layouts.admin')
@section('title', 'Kelola Produk')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="font-semibold text-zinc-100">Semua Produk</h2>
        <p class="text-zinc-500 text-sm">{{ $products->total() }} produk terdaftar</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-500 text-white font-semibold text-sm rounded-xl transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Produk
    </a>
</div>

{{-- Filters --}}
<form method="GET" class="flex gap-3 mb-5">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="flex-1 px-4 py-2.5 bg-zinc-900 border border-zinc-700 rounded-xl text-sm focus:outline-none focus:border-red-600 text-zinc-100 placeholder-zinc-500">
    <select name="category" class="px-4 py-2.5 bg-zinc-900 border border-zinc-700 rounded-xl text-sm text-zinc-300 focus:outline-none focus:border-red-600">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-sm font-medium rounded-xl transition-colors">Filter</button>
    @if(request('search') || request('category'))
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-400 text-sm font-medium rounded-xl transition-colors">Reset</a>
    @endif
</form>

<div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-x-auto">
    <table class="w-full text-sm min-w-[640px]">
        <thead>
            <tr class="border-b border-zinc-800 text-zinc-500 text-xs uppercase tracking-wider">
                <th class="text-left px-5 py-3.5 font-medium">Produk</th>
                <th class="text-left px-5 py-3.5 font-medium">Kategori</th>
                <th class="text-left px-5 py-3.5 font-medium">Harga</th>
                <th class="text-left px-5 py-3.5 font-medium">Stok</th>
                <th class="text-left px-5 py-3.5 font-medium">Status</th>
                <th class="text-right px-5 py-3.5 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse($products as $product)
            <tr class="hover:bg-zinc-800/50 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover bg-zinc-800 flex-shrink-0">
                        <div class="min-w-0">
                            <p class="font-medium text-zinc-200 truncate max-w-48">{{ $product->name }}</p>
                            <p class="text-zinc-500 text-xs">{{ $product->band_name }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 text-zinc-400">{{ $product->category->name }}</td>
                <td class="px-5 py-4 font-semibold text-zinc-200">{{ $product->formatted_price }}</td>
                <td class="px-5 py-4">
                    <span class="font-semibold {{ $product->stock == 0 ? 'text-red-400' : ($product->stock <= 5 ? 'text-amber-400' : 'text-green-400') }}">
                        {{ $product->stock }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    @if($product->is_available && $product->stock > 0)
                        <span class="inline-flex items-center gap-1 bg-green-900/40 text-green-400 text-xs font-semibold px-2 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 bg-zinc-800 text-zinc-500 text-xs font-semibold px-2 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 bg-zinc-600 rounded-full"></span>Nonaktif
                        </span>
                    @endif
                    @if($product->is_featured)
                        <span class="ml-1 inline-flex items-center gap-1 bg-red-900/40 text-red-400 text-xs font-semibold px-2 py-0.5 rounded-full">★</span>
                    @endif
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.products.edit', $product) }}" class="p-2 text-zinc-400 hover:text-blue-400 hover:bg-zinc-800 rounded-lg transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-zinc-400 hover:text-red-400 hover:bg-zinc-800 rounded-lg transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-12 text-center text-zinc-600">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($products->hasPages())
    <div class="px-5 py-4 border-t border-zinc-800">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection

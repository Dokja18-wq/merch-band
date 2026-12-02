@extends('layouts.admin')
@section('title', 'Kelola Kategori')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="font-semibold text-zinc-100">Semua Kategori</h2>
        <p class="text-zinc-500 text-sm">{{ $categories->total() }} kategori terdaftar</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-500 text-white font-semibold text-sm rounded-xl transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Kategori
    </a>
</div>

<div class="bg-zinc-900 border border-zinc-800 rounded-2xl overflow-x-auto">
    <table class="w-full text-sm min-w-[540px]">
        <thead>
            <tr class="border-b border-zinc-800 text-zinc-500 text-xs uppercase tracking-wider">
                <th class="text-left px-5 py-3.5 font-medium">Nama</th>
                <th class="text-left px-5 py-3.5 font-medium">Slug</th>
                <th class="text-left px-5 py-3.5 font-medium">Deskripsi</th>
                <th class="text-left px-5 py-3.5 font-medium">Produk</th>
                <th class="text-right px-5 py-3.5 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse($categories as $cat)
            <tr class="hover:bg-zinc-800/50 transition-colors">
                <td class="px-5 py-4 font-semibold text-zinc-200">{{ $cat->name }}</td>
                <td class="px-5 py-4 font-mono text-xs text-zinc-500">{{ $cat->slug }}</td>
                <td class="px-5 py-4 text-zinc-500 max-w-xs truncate">{{ $cat->description ?? '—' }}</td>
                <td class="px-5 py-4">
                    <span class="bg-zinc-800 text-zinc-400 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $cat->products_count }}</span>
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="p-2 text-zinc-400 hover:text-blue-400 hover:bg-zinc-800 rounded-lg transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-zinc-400 hover:text-red-400 hover:bg-zinc-800 rounded-lg transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-12 text-center text-zinc-600">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@php $editing = isset($category); $action = $editing ? route('admin.categories.update', $category) : route('admin.categories.store'); @endphp
@extends('layouts.admin')
@section('title', $editing ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="max-w-lg">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.categories.index') }}" class="p-2 text-zinc-500 hover:text-white hover:bg-zinc-800 rounded-lg transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="font-semibold text-zinc-100">{{ $editing ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h2>
    </div>

    @if($errors->any())
    <div class="mb-5 bg-red-900/30 border border-red-700/40 text-red-400 px-4 py-3 rounded-xl text-sm">
        <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6">
        <form method="POST" action="{{ $action }}" class="space-y-5">
            @csrf
            @if($editing) @method('PUT') @endif
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">Nama Kategori *</label>
                <input type="text" name="name" value="{{ old('name', $editing ? $category->name : '') }}" required class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-200 focus:outline-none focus:border-red-600 transition-colors" placeholder="mis. Baju, Topi...">
            </div>
            <div>
                <label class="block text-sm font-medium text-zinc-400 mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-200 focus:outline-none focus:border-red-600 transition-colors resize-none" placeholder="Deskripsi singkat kategori">{{ old('description', $editing ? $category->description : '') }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl transition-all">
                    {{ $editing ? 'Simpan' : 'Tambah Kategori' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-semibold rounded-xl transition-all">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

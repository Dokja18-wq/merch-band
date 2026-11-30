@php $editing = isset($product); $action = $editing ? route('admin.products.update', $product) : route('admin.products.store'); @endphp
@extends('layouts.admin')
@section('title', $editing ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.products.index') }}" class="p-2 text-zinc-500 hover:text-white hover:bg-zinc-800 rounded-lg transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h2 class="font-semibold text-zinc-100">{{ $editing ? 'Edit Produk' : 'Tambah Produk Baru' }}</h2>
    </div>

    @if($errors->any())
    <div class="mb-5 bg-red-900/30 border border-red-700/40 text-red-400 px-4 py-3 rounded-xl text-sm">
        <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($editing) @method('PUT') @endif

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-5">
            <h3 class="font-semibold text-zinc-300 text-sm uppercase tracking-wider">Info Produk</h3>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Kategori *</label>
                    <select name="category_id" required class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-200 focus:outline-none focus:border-red-600 transition-colors">
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $editing ? $product->category_id : '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Nama Band *</label>
                    <input type="text" name="band_name" value="{{ old('band_name', $editing ? $product->band_name : '') }}" required class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-200 focus:outline-none focus:border-red-600 transition-colors" placeholder="Nama Band">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Nama Produk *</label>
                    <input type="text" name="name" value="{{ old('name', $editing ? $product->name : '') }}" required class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-200 focus:outline-none focus:border-red-600 transition-colors" placeholder="Nama produk lengkap">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Deskripsi *</label>
                    <textarea name="description" required rows="4" class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-200 focus:outline-none focus:border-red-600 transition-colors resize-none" placeholder="Deskripsi produk...">{{ old('description', $editing ? $product->description : '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-5">
            <h3 class="font-semibold text-zinc-300 text-sm uppercase tracking-wider">Harga & Stok</h3>
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Harga (Rp) *</label>
                    <input type="number" name="price" value="{{ old('price', $editing ? $product->price : '') }}" required min="0" class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-200 focus:outline-none focus:border-red-600 transition-colors" placeholder="150000">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Stok *</label>
                    <input type="number" name="stock" value="{{ old('stock', $editing ? $product->stock : 0) }}" required min="0" class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-200 focus:outline-none focus:border-red-600 transition-colors">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Ukuran Tersedia</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach(['XS','S','M','L','XL','XXL','All Size'] as $sz)
                        @php $checked = old('sizes', $editing ? ($product->sizes ?? []) : []); @endphp
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="sizes[]" value="{{ $sz }}" class="w-4 h-4 rounded border-zinc-600 bg-zinc-800 text-red-600 focus:ring-red-600" {{ in_array($sz, $checked) ? 'checked' : '' }}>
                            <span class="text-sm text-zinc-300">{{ $sz }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-6 space-y-5">
            <h3 class="font-semibold text-zinc-300 text-sm uppercase tracking-wider">Gambar & Visibilitas</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Foto Utama (Depan)</label>
                    @if($editing && $product->image)
                    <div class="mb-3 flex items-center gap-3">
                        <img src="{{ $product->image_url }}" alt="" class="w-16 h-16 rounded-xl object-cover bg-zinc-800">
                        <span class="text-xs text-zinc-500">Foto utama saat ini.</span>
                    </div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-400 focus:outline-none focus:border-red-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-zinc-700 file:text-zinc-300 file:text-xs file:font-medium">
                    <p class="text-xs text-zinc-600 mt-1.5">JPG, PNG, WEBP. Maks 2MB.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-2">Foto Kedua (Belakang / Detail)</label>
                    @if($editing && $product->image_secondary)
                    <div class="mb-3 flex items-center gap-3">
                        <img src="{{ $product->image_secondary_url }}" alt="" class="w-16 h-16 rounded-xl object-cover bg-zinc-800">
                        <span class="text-xs text-zinc-500">Foto kedua saat ini.</span>
                    </div>
                    @endif
                    <input type="file" name="image_secondary" accept="image/*" class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-400 focus:outline-none focus:border-red-600 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-zinc-700 file:text-zinc-300 file:text-xs file:font-medium">
                    <p class="text-xs text-zinc-600 mt-1.5">JPG, PNG, WEBP. Maks 2MB.</p>
                </div>
            </div>
            <div class="flex gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_available" value="0">
                    <input type="checkbox" name="is_available" value="1" class="w-4 h-4 rounded border-zinc-600 bg-zinc-800 text-red-600 focus:ring-red-600" {{ old('is_available', $editing ? $product->is_available : true) ? 'checked' : '' }}>
                    <span class="text-sm text-zinc-300">Produk Aktif</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded border-zinc-600 bg-zinc-800 text-red-600 focus:ring-red-600" {{ old('is_featured', $editing ? $product->is_featured : false) ? 'checked' : '' }}>
                    <span class="text-sm text-zinc-300">Tampilkan sebagai Featured</span>
                </label>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl transition-all">
                {{ $editing ? 'Simpan Perubahan' : 'Tambah Produk' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="px-6 py-3 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-semibold rounded-xl transition-all">Batal</a>
        </div>
    </form>
</div>
@endsection

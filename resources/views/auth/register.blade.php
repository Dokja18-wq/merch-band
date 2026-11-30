@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-16 bg-gradient-to-b from-zinc-950 to-zinc-900">
    <div class="w-full max-w-md">

        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-6 group">
                <img src="{{ asset('images/tamagh-logo.jpg') }}" alt="TAMAGH Logo" class="w-10 h-10 rounded-xl object-cover border border-zinc-700 group-hover:border-red-500 transition-colors">
                <span class="font-brand font-bold text-xl">TAMAGH</span>
            </a>
            <h1 class="font-brand font-bold text-3xl text-white mb-2">Buat Akun</h1>
            <p class="text-zinc-500 text-sm">Daftar untuk pengalaman belanja lebih mudah</p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 shadow-2xl">
            @if($errors->any())
                <div class="mb-5 bg-red-900/30 border border-red-700/40 text-red-400 px-4 py-3 rounded-xl text-sm">
                    <ul class="space-y-1">@foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-zinc-300 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                        placeholder="Nama kamu">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-zinc-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                        placeholder="email@example.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-zinc-300 mb-2">No. HP (opsional)</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                        placeholder="08xxxxxxxxxx">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-zinc-300 mb-2">Password</label>
                    <input type="password" name="password" required minlength="8"
                        class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                        placeholder="Minimal 8 karakter">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-zinc-300 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                        placeholder="Ulangi password">
                </div>
                <button type="submit" class="w-full py-3.5 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl transition-all transform hover:-translate-y-0.5 shadow-lg shadow-red-900/40">
                    Buat Akun
                </button>
            </form>

            <div class="mt-6 text-center space-y-3">
                <p class="text-zinc-500 text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="text-red-400 hover:text-red-300 font-semibold">Masuk</a></p>
                <a href="{{ route('home') }}" class="block text-zinc-600 hover:text-zinc-400 text-sm transition-colors">
                    atau lanjutkan sebagai Tamu →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

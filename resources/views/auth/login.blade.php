@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-16 bg-gradient-to-b from-zinc-950 to-zinc-900">
    <div class="w-full max-w-md">

        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 mb-6 group">
                <img src="{{ asset('images/tamagh-logo.jpg') }}" alt="TAMAGH Logo" class="w-10 h-10 rounded-xl object-cover border border-zinc-700 group-hover:border-red-500 transition-colors">
                <span class="font-brand font-bold text-xl">TAMAGH</span>
            </a>
            <h1 class="font-brand font-bold text-3xl text-white mb-2">Masuk ke Akun</h1>
            <p class="text-zinc-500 text-sm">Gunakan akun admin untuk mengelola toko</p>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 shadow-2xl">
            @if($errors->any())
                <div class="mb-5 bg-red-900/30 border border-red-700/40 text-red-400 px-4 py-3 rounded-xl text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-zinc-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                        placeholder="email@example.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-zinc-300 mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 bg-zinc-800 border border-zinc-700 rounded-xl text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-red-600 transition-colors"
                        placeholder="••••••••">
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-zinc-600 bg-zinc-800 text-red-600 focus:ring-red-600">
                        <span class="text-sm text-zinc-400">Ingat saya</span>
                    </label>
                </div>
                <button type="submit" class="w-full py-3.5 bg-red-600 hover:bg-red-500 text-white font-bold rounded-xl transition-all transform hover:-translate-y-0.5 shadow-lg shadow-red-900/40">
                    Masuk
                </button>
            </form>

            <div class="mt-6 text-center space-y-3">
                <p class="text-zinc-500 text-sm">Belum punya akun?</p>
                <a href="{{ route('register') }}" class="block w-full py-3 border border-zinc-600 hover:border-zinc-400 text-zinc-300 hover:text-white font-semibold rounded-xl text-sm text-center transition-all">
                    Buat Akun Baru
                </a>
                <a href="{{ route('home') }}" class="block text-zinc-600 hover:text-zinc-400 text-sm transition-colors">
                    atau lanjutkan sebagai Tamu →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

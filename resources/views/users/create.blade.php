@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('users.index') }}" class="text-gray-400 hover:text-white inline-flex items-center mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        <h1 class="text-2xl font-bold text-white">Tambah User</h1>
        <p class="text-gray-400 mt-1">Buat akun baru untuk operator atau admin</p>
    </div>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="glass-card rounded-xl p-6 space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 focus:outline-none @error('name') border-red-500 @enderror"
                       placeholder="Masukkan nama lengkap">
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email <span class="text-red-400">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 focus:outline-none @error('email') border-red-500 @enderror"
                       placeholder="contoh@email.com">
                @error('email')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-gray-300 mb-2">Role <span class="text-red-400">*</span></label>
                <select name="role" id="role" required
                        class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 focus:outline-none @error('role') border-red-500 @enderror">
                    @foreach($roles as $role)
                        <option value="{{ $role->value }}" {{ old('role') == $role->value ? 'selected' : '' }}>
                            {{ $role->label() }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password <span class="text-red-400">*</span></label>
                <input type="password" name="password" id="password" required
                       class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 focus:outline-none @error('password') border-red-500 @enderror"
                       placeholder="Minimal 8 karakter">
                @error('password')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Konfirmasi Password <span class="text-red-400">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 focus:outline-none"
                       placeholder="Ulangi password">
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('users.index') }}" class="px-6 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium rounded-lg hover:from-emerald-600 hover:to-teal-600 transition-all">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('categories.index') }}" class="text-gray-400 hover:text-white inline-flex items-center mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        <h1 class="text-2xl font-bold text-white">Tambah Kategori</h1>
    </div>

    <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="glass-card rounded-xl p-6 space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Nama Kategori <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 @error('name') border-red-500 @enderror"
                       placeholder="Contoh: Furniture">
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Deskripsi</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500"
                          placeholder="Deskripsi singkat kategori...">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="color" class="block text-sm font-medium text-gray-300 mb-2">Warna</label>
                    <input type="color" name="color" id="color" value="{{ old('color', '#10B981') }}"
                           class="w-full h-10 bg-dark-700 border border-gray-700 rounded-lg cursor-pointer">
                </div>

                <div>
                    <label for="parent_id" class="block text-sm font-medium text-gray-300 mb-2">Parent Kategori</label>
                    <select name="parent_id" id="parent_id"
                            class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                        <option value="">Tidak ada (Kategori Utama)</option>
                        @foreach($parents as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('categories.index') }}" class="px-6 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium rounded-lg hover:from-emerald-600 hover:to-teal-600 transition-all">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Location')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('locations.index') }}" class="text-gray-400 hover:text-white inline-flex items-center mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back
        </a>
        <h1 class="text-2xl font-bold text-white">Edit Location</h1>
        <p class="text-gray-400 mt-1">{{ $location->code }} - {{ $location->name }}</p>
    </div>

    <form action="{{ route('locations.update', $location) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="glass-card rounded-xl p-6 space-y-6">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-300 mb-2">Location Code <span class="text-red-400">*</span></label>
                    <input type="text" name="code" id="code" value="{{ old('code', $location->code) }}" required
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-300 mb-2">Type <span class="text-red-400">*</span></label>
                    <select name="type" id="type" required
                            class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                        @foreach($types as $type)
                            <option value="{{ $type->value }}" {{ old('type', $location->type->value) == $type->value ? 'selected' : '' }}>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Location Name <span class="text-red-400">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $location->name) }}" required
                       class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="parent_id" class="block text-sm font-medium text-gray-300 mb-2">Parent Location</label>
                <select name="parent_id" id="parent_id"
                        class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                    <option value="">None (Main Location)</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $location->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->code }} - {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">{{ old('description', $location->description) }}</textarea>
            </div>

            <div>
                <label class="flex items-center space-x-3">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $location->is_active) ? 'checked' : '' }}
                           class="w-5 h-5 rounded bg-dark-700 border-gray-600 text-emerald-500 focus:ring-emerald-500">
                    <span class="text-gray-300">Active Location</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('locations.index') }}" class="px-6 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium rounded-lg hover:from-emerald-600 hover:to-teal-600 transition-all">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

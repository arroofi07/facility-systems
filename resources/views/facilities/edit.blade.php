@extends('layouts.app')

@section('title', 'Edit Facility')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('facilities.show', $facility) }}" class="text-gray-400 hover:text-white inline-flex items-center mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back
        </a>
        <h1 class="text-2xl font-bold text-white">Edit Facility</h1>
        <p class="text-gray-400 mt-1">{{ $facility->name }}</p>
    </div>

    <!-- Form -->
    <form action="{{ route('facilities.update', $facility) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="glass-card rounded-xl p-6 space-y-6">
            <!-- Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Facility Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $facility->name) }}" required
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-300 mb-2">Category <span class="text-red-400">*</span></label>
                    <select name="category_id" id="category_id" required
                            class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $facility->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="location_id" class="block text-sm font-medium text-gray-300 mb-2">Location</label>
                    <select name="location_id" id="location_id"
                            class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                        <option value="">Select Location</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ old('location_id', $facility->location_id) == $location->id ? 'selected' : '' }}>
                                {{ $location->code }} - {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="condition" class="block text-sm font-medium text-gray-300 mb-2">Condition <span class="text-red-400">*</span></label>
                    <select name="condition" id="condition" required
                            class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                        @foreach($conditions as $condition)
                            <option value="{{ $condition->value }}" {{ old('condition', $facility->condition->value) == $condition->value ? 'selected' : '' }}>
                                {{ $condition->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="acquisition_date" class="block text-sm font-medium text-gray-300 mb-2">Acquisition Date</label>
                    <input type="date" name="acquisition_date" id="acquisition_date"
                           value="{{ old('acquisition_date', $facility->acquisition_date?->format('Y-m-d')) }}"
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                </div>
            </div>

            <!-- Barcode Section -->
            <div class="border-t border-gray-700 pt-6">
                <h3 class="text-lg font-medium text-white mb-4">Barcode</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">System QR Code</label>
                        <code class="text-emerald-400 bg-emerald-500/10 px-3 py-2 rounded block">{{ $facility->qr_code }}</code>
                        <p class="text-gray-500 text-xs mt-1">This QR Code is auto-generated and cannot be changed</p>
                    </div>

                    <div>
                        <label for="barcode" class="block text-sm font-medium text-gray-300 mb-2">Factory Barcode</label>
                        <input type="text" name="barcode" id="barcode" value="{{ old('barcode', $facility->barcode) }}"
                               class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500 @error('barcode') border-red-500 @enderror"
                               placeholder="Leave empty if none">
                        @error('barcode')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="border-t border-gray-700 pt-6">
                <h3 class="text-lg font-medium text-white mb-4">Additional Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-300 mb-2">Brand/Merk</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand', $facility->brand) }}"
                               class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                    </div>

                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-300 mb-2">Model</label>
                        <input type="text" name="model" id="model" value="{{ old('model', $facility->model) }}"
                               class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                    </div>

                    <div>
                        <label for="serial_number" class="block text-sm font-medium text-gray-300 mb-2">Serial Number</label>
                        <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number', $facility->serial_number) }}"
                               class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                    </div>
                </div>

                <div class="mt-6">
                    <label for="acquisition_cost" class="block text-sm font-medium text-gray-300 mb-2">Acquisition Cost (Rp)</label>
                    <input type="number" name="acquisition_cost" id="acquisition_cost"
                           value="{{ old('acquisition_cost', $facility->acquisition_cost) }}" min="0" step="1000"
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                </div>

                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">{{ old('description', $facility->description) }}</textarea>
                </div>

                <div class="mt-6">
                    <label for="image" class="block text-sm font-medium text-gray-300 mb-2">Facility Photo</label>
                    @if($facility->image)
                    <div class="mb-4">
                        <img src="{{ Storage::url($facility->image) }}" alt="{{ $facility->name }}" class="w-32 h-32 object-cover rounded-lg">
                        <p class="text-gray-500 text-xs mt-1">Current photo</p>
                    </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-500/20 file:text-emerald-400 hover:file:bg-emerald-500/30">
                    <p class="text-gray-500 text-sm mt-1">Leave empty if you don't want to change the photo.</p>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end gap-4">
            <a href="{{ route('facilities.show', $facility) }}"
               class="px-6 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-medium rounded-lg transition-all">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection

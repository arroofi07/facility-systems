@extends('layouts.app')

@section('title', 'Add Facility')

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('facilities.index') }}" class="text-gray-400 hover:text-white inline-flex items-center mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back
        </a>
        <h1 class="text-2xl font-bold text-white">Add New Facility</h1>
        <p class="text-gray-400 mt-1">Fill in the facility data to be registered</p>
    </div>

    <!-- Form -->
    <form action="{{ route('facilities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="glass-card rounded-xl p-6 space-y-6">
            <!-- Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Facility Name <span class="text-red-400">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 @error('name') border-red-500 @enderror"
                           placeholder="Example: Student Desk Model A">
                    @error('name')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-300 mb-2">Category <span class="text-red-400">*</span></label>
                    <select name="category_id" id="category_id" required
                            class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500 @error('category_id') border-red-500 @enderror">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="location_id" class="block text-sm font-medium text-gray-300 mb-2">Location</label>
                    <select name="location_id" id="location_id"
                            class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                        <option value="">Select Location</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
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
                            <option value="{{ $condition->value }}" {{ old('condition', 'good') == $condition->value ? 'selected' : '' }}>
                                {{ $condition->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="acquisition_date" class="block text-sm font-medium text-gray-300 mb-2">Acquisition Date</label>
                    <input type="date" name="acquisition_date" id="acquisition_date" value="{{ old('acquisition_date') }}"
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                </div>
            </div>

            <!-- Barcode Section -->
            <div class="border-t border-gray-700 pt-6">
                <h3 class="text-lg font-medium text-white mb-4">Barcode</h3>
                <p class="text-gray-400 text-sm mb-4">Manual input or click Generate button to create barcode automatically.</p>

                <div>
                    <label for="barcode" class="block text-sm font-medium text-gray-300 mb-2">Barcode</label>
                    <div class="flex gap-2">
                        <input type="text" name="barcode" id="barcode" value="{{ old('barcode', request('barcode')) }}"
                               class="flex-1 px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500 @error('barcode') border-red-500 @enderror"
                               placeholder="Scan or type barcode">
                        <button type="button" id="generate-barcode-btn"
                                class="px-4 py-2 bg-emerald-500/20 text-emerald-400 rounded-lg hover:bg-emerald-500/30 transition-colors inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span>Generate</span>
                        </button>
                    </div>
                    <p class="text-gray-500 text-sm mt-2">Format: FAC-{KATEGORI}-{TAHUN}-{URUTAN}</p>
                    @error('barcode')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Additional Info -->
            <div class="border-t border-gray-700 pt-6">
                <h3 class="text-lg font-medium text-white mb-4">Additional Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-300 mb-2">Brand/Merk</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand') }}"
                               class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500"
                               placeholder="Example: Samsung">
                    </div>

                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-300 mb-2">Model</label>
                        <input type="text" name="model" id="model" value="{{ old('model') }}"
                               class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500"
                               placeholder="Example: Galaxy Tab A8">
                    </div>

                    <div>
                        <label for="serial_number" class="block text-sm font-medium text-gray-300 mb-2">Serial Number</label>
                        <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number') }}"
                               class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500"
                               placeholder="Serial number">
                    </div>
                </div>

                <div class="mt-6">
                    <label for="acquisition_cost" class="block text-sm font-medium text-gray-300 mb-2">Acquisition Cost (Rp)</label>
                    <input type="number" name="acquisition_cost" id="acquisition_cost" value="{{ old('acquisition_cost') }}" min="0" step="1000"
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500"
                           placeholder="0">
                </div>

                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500"
                              placeholder="Notes or additional description...">{{ old('description') }}</textarea>
                </div>

                <div class="mt-6">
                    <label for="image" class="block text-sm font-medium text-gray-300 mb-2">Facility Photo</label>
                    <input type="file" name="image" id="image" accept="image/*"
                           class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-500/20 file:text-emerald-400 hover:file:bg-emerald-500/30">
                    <p class="text-gray-500 text-sm mt-1">Format: JPG, PNG, GIF. Maximum 5MB.</p>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end gap-4">
            <a href="{{ route('facilities.index') }}"
               class="px-6 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors">
                Cancel
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-medium rounded-lg transition-all">
                Save Facility
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const generateBtn = document.getElementById('generate-barcode-btn');
    const barcodeInput = document.getElementById('barcode');
    const categorySelect = document.getElementById('category_id');

    generateBtn.addEventListener('click', async function() {
        const categoryId = categorySelect.value;

        if (!categoryId) {
            alert('Please select a category first before generating barcode.');
            categorySelect.focus();
            return;
        }

        // Loading state
        const originalContent = generateBtn.innerHTML;
        generateBtn.disabled = true;
        generateBtn.innerHTML = `
            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Loading...</span>
        `;

        try {
            const response = await fetch('{{ route("facilities.generate-barcode") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ category_id: categoryId }),
            });

            const data = await response.json();

            if (response.ok) {
                barcodeInput.value = data.barcode;
                barcodeInput.focus();
            } else {
                alert(data.message || 'Failed to generate barcode.');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while generating barcode.');
        } finally {
            generateBtn.disabled = false;
            generateBtn.innerHTML = originalContent;
        }
    });
});
</script>
@endpush
@endsection

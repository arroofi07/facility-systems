@extends('layouts.app')

@section('title', $facility->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
            <a href="{{ route('facilities.index') }}" class="text-gray-400 hover:text-white inline-flex items-center mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Daftar
            </a>
            <h1 class="text-2xl font-bold text-white">{{ $facility->name }}</h1>
            <p class="text-gray-400 mt-1">{{ $facility->category->name }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('facilities.label', $facility) }}" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-dark-700 text-gray-300 rounded-lg hover:bg-dark-600 transition-colors border border-gray-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak Label
            </a>
            @can('update', $facility)
            <a href="{{ route('facilities.edit', $facility) }}"
               class="inline-flex items-center px-4 py-2 bg-emerald-500/20 text-emerald-400 rounded-lg hover:bg-emerald-500/30 transition-colors border border-emerald-500/30">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Detail Card -->
            <div class="glass-card rounded-xl p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Informasi Fasilitas</h2>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Kode Aset</p>
                        <code class="text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded text-sm">{{ $facility->asset_code }}</code>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Kondisi</p>
                        <span class="px-2 py-1 text-sm rounded-full border {{ $facility->condition->badgeClass() }}">
                            {{ $facility->condition->label() }}
                        </span>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Kategori</p>
                        <p class="text-white">{{ $facility->category->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Lokasi</p>
                        <p class="text-white">{{ $facility->location?->name ?? '-' }}</p>
                        @if($facility->location)
                        <p class="text-gray-500 text-xs">{{ $facility->location->code }}</p>
                        @endif
                    </div>
                    @if($facility->brand)
                    <div>
                        <p class="text-gray-500 text-sm">Brand</p>
                        <p class="text-white">{{ $facility->brand }}</p>
                    </div>
                    @endif
                    @if($facility->model)
                    <div>
                        <p class="text-gray-500 text-sm">Model</p>
                        <p class="text-white">{{ $facility->model }}</p>
                    </div>
                    @endif
                    @if($facility->serial_number)
                    <div>
                        <p class="text-gray-500 text-sm">Serial Number</p>
                        <p class="text-white font-mono text-sm">{{ $facility->serial_number }}</p>
                    </div>
                    @endif
                    @if($facility->acquisition_date)
                    <div>
                        <p class="text-gray-500 text-sm">Tanggal Perolehan</p>
                        <p class="text-white">{{ $facility->acquisition_date->format('d M Y') }}</p>
                    </div>
                    @endif
                    @if($facility->acquisition_cost)
                    <div>
                        <p class="text-gray-500 text-sm">Harga Perolehan</p>
                        <p class="text-white">Rp {{ number_format($facility->acquisition_cost, 0, ',', '.') }}</p>
                    </div>
                    @endif
                    @if($facility->barcode)
                    <div>
                        <p class="text-gray-500 text-sm">Barcode Pabrik</p>
                        <code class="text-blue-400 bg-blue-500/10 px-2 py-1 rounded text-sm">{{ $facility->barcode }}</code>
                    </div>
                    @endif
                </div>

                @if($facility->description)
                <div class="mt-6 pt-6 border-t border-gray-700">
                    <p class="text-gray-500 text-sm mb-2">Deskripsi</p>
                    <p class="text-gray-300">{{ $facility->description }}</p>
                </div>
                @endif
            </div>

            <!-- Update Condition -->
            <div class="glass-card rounded-xl p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Update Kondisi</h2>

                <form action="{{ route('facilities.update-condition', $facility) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="condition" class="block text-sm font-medium text-gray-300 mb-2">Kondisi Baru</label>
                        <select name="condition" id="condition" required
                                class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white focus:border-emerald-500">
                            @foreach(\App\Enums\FacilityCondition::cases() as $condition)
                                <option value="{{ $condition->value }}" {{ $facility->condition === $condition ? 'selected' : '' }}>
                                    {{ $condition->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-300 mb-2">Catatan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="2"
                                  class="w-full px-4 py-2 bg-dark-700 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-emerald-500"
                                  placeholder="Tambahkan catatan..."></textarea>
                    </div>

                    <button type="submit"
                            class="px-4 py-2 bg-emerald-500/20 text-emerald-400 rounded-lg hover:bg-emerald-500/30 transition-colors border border-emerald-500/30">
                        Update Kondisi
                    </button>
                </form>
            </div>

            <!-- History -->
            @if($facility->histories->count() > 0)
            <div class="glass-card rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-white">Riwayat Perubahan</h2>
                    @if($facility->histories->count() > 5)
                    <button type="button" onclick="openHistoryModal()"
                            class="text-sm text-emerald-400 hover:text-emerald-300 transition-colors inline-flex items-center gap-1">
                        Lihat Semua ({{ $facility->histories->count() }})
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    @endif
                </div>

                <div class="space-y-4">
                    @foreach($facility->histories->take(5) as $history)
                    <div class="flex items-start gap-3 text-sm">
                        <div class="w-2 h-2 rounded-full bg-gray-600 mt-2 shrink-0"></div>
                        <div class="flex-1 min-w-0">
                            <p class="text-gray-300">
                                <span class="{{ $history->action_color }}">{{ $history->action_label }}</span>
                                @if($history->field_changed)
                                    - {{ $history->field_changed }}:
                                    <span class="text-red-400 line-through">{{ $history->old_value }}</span>
                                    <span class="text-emerald-400">{{ $history->new_value }}</span>
                                @endif
                            </p>
                            @if($history->notes)
                            <p class="text-gray-500">{{ $history->notes }}</p>
                            @endif
                            <p class="text-gray-600 text-xs mt-1">
                                {{ $history->user?->name ?? 'System' }} &middot; {{ $history->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- QR Code -->
            <div class="glass-card rounded-xl p-6 text-center">
                <h2 class="text-lg font-semibold text-white mb-4">QR Code</h2>
                <div class="bg-white p-4 rounded-lg inline-block">
                    {!! $qrCodeSvg !!}
                </div>
                <p class="text-gray-500 text-sm mt-4">{{ $facility->qr_code }}</p>
            </div>

            <!-- Image -->
            @if($facility->image)
            <div class="glass-card rounded-xl p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Foto</h2>
                <img src="{{ Storage::url($facility->image) }}" alt="{{ $facility->name }}"
                     class="w-full rounded-lg">
            </div>
            @endif

            <!-- Meta -->
            <div class="glass-card rounded-xl p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Informasi Sistem</h2>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-500">Dibuat oleh</p>
                        <p class="text-gray-300">{{ $facility->createdBy?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Dibuat pada</p>
                        <p class="text-gray-300">{{ $facility->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    @if($facility->updated_by)
                    <div>
                        <p class="text-gray-500">Diperbarui oleh</p>
                        <p class="text-gray-300">{{ $facility->updatedBy?->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Diperbarui pada</p>
                        <p class="text-gray-300">{{ $facility->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Delete -->
            @can('delete', $facility)
            <div class="glass-card rounded-xl p-6 border border-red-500/20">
                <h2 class="text-lg font-semibold text-red-400 mb-2">Hapus Fasilitas</h2>
                <p class="text-gray-500 text-sm mb-4">Tindakan ini tidak dapat dibatalkan.</p>
                <form action="{{ route('facilities.destroy', $facility) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-4 py-2 bg-red-500/20 text-red-400 rounded-lg hover:bg-red-500/30 transition-colors border border-red-500/30">
                        Hapus Fasilitas
                    </button>
                </form>
            </div>
            @endcan
        </div>
    </div>
</div>

<!-- History Modal -->
@if($facility->histories->count() > 5)
<div id="historyModal" class="fixed inset-0 z-50 hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeHistoryModal()"></div>

    <!-- Modal Content -->
    <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-2xl sm:max-h-[80vh] bg-dark-800 border border-gray-700 rounded-xl shadow-2xl flex flex-col">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-700">
            <h3 class="text-lg font-semibold text-white">Riwayat Perubahan</h3>
            <button type="button" onclick="closeHistoryModal()"
                    class="p-2 text-gray-400 hover:text-white hover:bg-dark-700 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto px-6 py-4">
            <div class="space-y-4">
                @foreach($facility->histories as $history)
                <div class="flex items-start gap-3 text-sm">
                    <div class="w-2 h-2 rounded-full bg-gray-600 mt-2 shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-300">
                            <span class="{{ $history->action_color }}">{{ $history->action_label }}</span>
                            @if($history->field_changed)
                                - {{ $history->field_changed }}:
                                <span class="text-red-400 line-through">{{ $history->old_value }}</span>
                                <span class="text-emerald-400">{{ $history->new_value }}</span>
                            @endif
                        </p>
                        @if($history->notes)
                        <p class="text-gray-500">{{ $history->notes }}</p>
                        @endif
                        <p class="text-gray-600 text-xs mt-1">
                            {{ $history->user?->name ?? 'System' }} &middot; {{ $history->created_at->format('d M Y, H:i') }} ({{ $history->created_at->diffForHumans() }})
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t border-gray-700 flex justify-end">
            <button type="button" onclick="closeHistoryModal()"
                    class="px-4 py-2 bg-gray-700 text-gray-300 rounded-lg hover:bg-gray-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function openHistoryModal() {
    document.getElementById('historyModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeHistoryModal() {
    document.getElementById('historyModal').classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeHistoryModal();
    }
});
</script>
@endif
@endsection

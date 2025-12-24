@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome -->
    <div class="glass-card rounded-2xl p-6 md:p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Selamat Datang, {{ Auth::user()->name }}!</h1>
                <p class="text-gray-400 mt-1">Kelola fasilitas sekolah dengan mudah</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('facilities.scanner') }}"
                   class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium rounded-lg hover:from-emerald-600 hover:to-teal-600 transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h2m14 0h2M6.343 6.343l1.414 1.414m10.486 10.486l1.414 1.414M6.343 17.657l-1.414 1.414M16 4v1"/>
                    </svg>
                    Scan Fasilitas
                </a>
                @if(auth()->user()->isAdmin())
                <a href="{{ route('facilities.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-dark-700 text-gray-300 font-medium rounded-lg border border-gray-700 hover:bg-dark-600 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Fasilitas
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Total Fasilitas</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $stats['total_facilities'] }}</p>
                </div>
                <div class="w-12 h-12 bg-emerald-500/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Kategori</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $stats['total_categories'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Lokasi</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $stats['total_locations'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm">Perlu Perhatian</p>
                    <p class="text-3xl font-bold text-white mt-1">{{ $stats['needs_attention'] }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-500/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- By Category -->
        <div class="glass-card rounded-xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Fasilitas per Kategori</h2>
            @if($stats['by_category']->count() > 0)
            <div class="space-y-3">
                @foreach($stats['by_category'] as $category)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $category->color ?? '#10b981' }}"></div>
                        <span class="text-gray-300">{{ $category->name }}</span>
                    </div>
                    <span class="text-white font-medium">{{ $category->facilities_count }}</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-8">Belum ada data kategori</p>
            @endif
        </div>

        <!-- By Condition -->
        <div class="glass-card rounded-xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Kondisi Fasilitas</h2>
            @if($stats['by_condition']->count() > 0)
            <div class="space-y-3">
                @php
                    $conditions = [
                        'excellent' => ['label' => 'Sangat Baik', 'color' => 'bg-green-500'],
                        'good' => ['label' => 'Baik', 'color' => 'bg-blue-500'],
                        'fair' => ['label' => 'Cukup', 'color' => 'bg-yellow-500'],
                        'poor' => ['label' => 'Kurang Baik', 'color' => 'bg-orange-500'],
                        'damaged' => ['label' => 'Rusak', 'color' => 'bg-red-500'],
                        'disposed' => ['label' => 'Dihapuskan', 'color' => 'bg-gray-500'],
                    ];
                    $total = $stats['by_condition']->sum();
                @endphp
                @foreach($stats['by_condition'] as $condition => $count)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-gray-300">{{ $conditions[$condition]['label'] ?? $condition }}</span>
                        <span class="text-white font-medium">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-dark-600 rounded-full h-2">
                        <div class="{{ $conditions[$condition]['color'] ?? 'bg-gray-500' }} h-2 rounded-full" style="width: {{ $total > 0 ? ($count / $total * 100) : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 text-center py-8">Belum ada data fasilitas</p>
            @endif
        </div>
    </div>

    <!-- Recent Facilities -->
    <div class="glass-card rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-white">Fasilitas Terbaru</h2>
            <a href="{{ route('facilities.index') }}" class="text-emerald-400 hover:text-emerald-300 text-sm">Lihat Semua →</a>
        </div>

        @if($stats['recent_facilities']->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-gray-500 text-sm">
                        <th class="pb-3 font-medium">Nama</th>
                        <th class="pb-3 font-medium">Kode</th>
                        <th class="pb-3 font-medium">Kategori</th>
                        <th class="pb-3 font-medium">Lokasi</th>
                        <th class="pb-3 font-medium">Kondisi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700/50">
                    @foreach($stats['recent_facilities'] as $facility)
                    <tr class="hover:bg-white/5">
                        <td class="py-3">
                            <a href="{{ route('facilities.show', $facility) }}" class="text-white hover:text-emerald-400">
                                {{ $facility->name }}
                            </a>
                        </td>
                        <td class="py-3">
                            <code class="text-emerald-400 text-sm">{{ $facility->asset_code }}</code>
                        </td>
                        <td class="py-3 text-gray-400">{{ $facility->category->name }}</td>
                        <td class="py-3 text-gray-400">{{ $facility->location?->code ?? '-' }}</td>
                        <td class="py-3">
                            <span class="px-2 py-1 text-xs rounded-full border {{ $facility->condition->badgeClass() }}">
                                {{ $facility->condition->label() }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12">
            <svg class="w-12 h-12 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <p class="text-gray-500 mb-4">Belum ada fasilitas terdaftar</p>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('facilities.create') }}" class="text-emerald-400 hover:underline">Tambah fasilitas pertama →</a>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection

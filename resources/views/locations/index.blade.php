@extends('layouts.app')

@section('title', 'Locations')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Locations</h1>
            <p class="text-gray-400 mt-1">Manage buildings, floors, and rooms</p>
        </div>
        <a href="{{ route('locations.create') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-medium rounded-lg transition-all">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Add Location
        </a>
    </div>

    <!-- Table -->
    <div class="glass-card rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-dark-700/50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Parent</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Facilities</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700/50">
                @forelse($locations as $location)
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4">
                        <code class="text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded text-sm">{{ $location->code }}</code>
                    </td>
                    <td class="px-6 py-4 text-white">{{ $location->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-700 text-gray-300">
                            {{ $location->type->label() }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-400">
                        {{ $location->parent?->name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-gray-300">
                        {{ $location->facilities_count }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-2">
                            <a href="{{ route('locations.edit', $location) }}" class="p-2 text-gray-400 hover:text-emerald-400 transition-colors" title="Edit">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            @if($location->facilities_count == 0)
                            <form action="{{ route('locations.destroy', $location) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this location?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-400 transition-colors" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        No locations yet. <a href="{{ route('locations.create') }}" class="text-emerald-400 hover:underline">Add first location</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if($locations->hasPages())
        <div class="px-6 py-4 border-t border-gray-700/50 bg-dark-800/30">
            {{ $locations->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

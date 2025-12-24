@extends('layouts.app')

@section('title', 'Riwayat Login')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Riwayat Login</h1>
            <p class="text-gray-400 mt-1">Monitor aktivitas login user</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-card rounded-xl p-4">
        <form method="GET" action="{{ route('login-activities.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <label for="user_id" class="block text-sm font-medium text-gray-400 mb-1">User</label>
                <select name="user_id" id="user_id" class="w-full px-4 py-2 bg-dark-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    <option value="">Semua User</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <label for="action" class="block text-sm font-medium text-gray-400 mb-1">Aktivitas</label>
                <select name="action" id="action" class="w-full px-4 py-2 bg-dark-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                    <option value="">Semua Aktivitas</option>
                    <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>Login</option>
                    <option value="logout" {{ request('action') == 'logout' ? 'selected' : '' }}>Logout</option>
                    <option value="failed" {{ request('action') == 'failed' ? 'selected' : '' }}>Gagal Login</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white font-medium rounded-lg transition-all">
                    Filter
                </button>
                @if(request()->hasAny(['user_id', 'action']))
                <a href="{{ route('login-activities.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-all">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="glass-card rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-dark-700/50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Aktivitas</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Browser</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700/50">
                @forelse($activities as $activity)
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center mr-3">
                                <span class="text-white font-semibold text-sm">{{ strtoupper(substr($activity->user->name ?? '?', 0, 2)) }}</span>
                            </div>
                            <div>
                                <div class="text-white font-medium">{{ $activity->user->name ?? 'Deleted User' }}</div>
                                <div class="text-gray-400 text-sm">{{ $activity->user->email ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $badgeClasses = [
                                'login' => 'bg-green-500/20 text-green-400',
                                'logout' => 'bg-blue-500/20 text-blue-400',
                                'failed' => 'bg-red-500/20 text-red-400',
                            ];
                            $labels = [
                                'login' => 'Login',
                                'logout' => 'Logout',
                                'failed' => 'Gagal Login',
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs rounded-full {{ $badgeClasses[$activity->action] ?? 'bg-gray-500/20 text-gray-400' }}">
                            {{ $labels[$activity->action] ?? ucfirst($activity->action) }}
                        </span>
                    </td>
                                        <td class="px-6 py-4 text-gray-400 text-sm max-w-xs truncate" title="{{ $activity->user_agent }}">
                        {{ Str::limit($activity->user_agent, 50) }}
                    </td>
                    <td class="px-6 py-4 text-gray-400 text-sm">
                        <span title="{{ $activity->created_at->format('d M Y, H:i:s') }} WIB" class="cursor-help">
                            {{ $activity->created_at->diffForHumans() }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        Belum ada aktivitas login.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if($activities->hasPages())
        <div class="px-6 py-4 border-t border-gray-700/50 bg-dark-800/30">
            {{ $activities->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

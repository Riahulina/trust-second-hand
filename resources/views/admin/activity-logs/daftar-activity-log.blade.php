
@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Activity Log</h1>
        <p class="text-sm text-slate-500 mt-1">
            Riwayat aktivitas pengguna dan sistem TRUSTMARKET.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total Aktivitas</p>
            <p class="text-2xl font-bold text-slate-800 mt-2">{{ $totalLogs }}</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Aktivitas Hari Ini</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">{{ $todayLogs }}</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Aktivitas Admin</p>
            <p class="text-2xl font-bold text-violet-600 mt-2">{{ $adminLogs }}</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Aktivitas Sistem</p>
            <p class="text-2xl font-bold text-amber-600 mt-2">{{ $systemLogs }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}"
            class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-3">

            <input type="text" name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Cari aktivitas, pengguna, IP..."
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm">

            <select name="action" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Aktivitas</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}"
                        {{ ($filters['action'] ?? '') === $action ? 'selected' : '' }}>
                        {{ $action }}
                    </option>
                @endforeach
            </select>

            <select name="user_id" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Pengguna</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ (string) ($filters['user_id'] ?? '') === (string) $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="date_from"
                value="{{ $filters['date_from'] ?? '' }}"
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm">

            <input type="date" name="date_to"
                value="{{ $filters['date_to'] ?? '' }}"
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm">

            <div class="flex gap-2 md:col-span-2 xl:col-span-5">
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.activity-logs.index') }}"
                    class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h2 class="font-semibold text-slate-800">Riwayat Aktivitas</h2>
            <p class="text-xs text-slate-500 mt-1">
                Data aktivitas ditampilkan dari tabel activity_logs.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Waktu</th>
                        <th class="px-5 py-3 font-semibold">Pengguna</th>
                        <th class="px-5 py-3 font-semibold">Aktivitas</th>
                        <th class="px-5 py-3 font-semibold">Keterangan</th>
                        <th class="px-5 py-3 font-semibold">Objek</th>
                        <th class="px-5 py-3 font-semibold">IP Address</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        @php
                            $subjectName = $log->subject
                                ? class_basename($log->subject)
                                : ($log->subject_type ? class_basename($log->subject_type) : null);
                        @endphp

                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                                {{ $log->created_at?->format('d/m/Y H:i:s') }}
                            </td>

                            <td class="px-5 py-4">
                                @if($log->user)
                                    <p class="font-semibold text-slate-800">{{ $log->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $log->user->email }}</p>
                                @else
                                    <span class="text-xs rounded-full bg-amber-100 text-amber-700 px-2 py-1">
                                        Sistem / Webhook
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-blue-50 text-blue-700 px-2 py-1 text-xs font-semibold">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td class="px-5 py-4 min-w-64 text-slate-600">
                                {{ $log->description ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                @if($subjectName)
                                    {{ $subjectName }}
                                    @if($log->subject_id)
                                        #{{ $log->subject_id }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-slate-500">
                                {{ $log->ip_address ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-semibold text-slate-700">Belum ada aktivitas</p>
                                <p class="text-sm text-slate-500 mt-1">
                                    Aktivitas yang tercatat akan muncul di halaman ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

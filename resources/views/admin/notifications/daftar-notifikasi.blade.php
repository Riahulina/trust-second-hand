
@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Notifikasi</h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola pemberitahuan yang diterima oleh administrator.
            </p>
        </div>

        @if($unreadNotifications > 0)
            <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                @csrf
                <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 text-green-700 px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Total Notifikasi</p>
            <p class="text-2xl font-bold text-slate-800 mt-2">{{ $totalNotifications }}</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Belum Dibaca</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">{{ $unreadNotifications }}</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Sudah Dibaca</p>
            <p class="text-2xl font-bold text-green-600 mt-2">{{ $readNotifications }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <form method="GET" action="{{ route('admin.notifications.index') }}"
            class="flex flex-wrap items-center gap-3">
            <select name="status"
                class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Notifikasi</option>
                <option value="unread" {{ $status === 'unread' ? 'selected' : '' }}>Belum Dibaca</option>
                <option value="read" {{ $status === 'read' ? 'selected' : '' }}>Sudah Dibaca</option>
            </select>

            <button type="submit"
                class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm hover:bg-slate-700">
                Filter
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h2 class="font-semibold text-slate-800">Daftar Pemberitahuan</h2>
        </div>

        @forelse($notifications as $notification)
            @php
                $data = $notification->data ?? [];
                $isUnread = is_null($notification->read_at);
            @endphp

            <div class="p-5 border-b border-slate-100 {{ $isUnread ? 'bg-blue-50/50' : 'bg-white' }}">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                    <div class="flex gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center
                            {{ $isUnread ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500' }}">
                            <span class="text-lg">🔔</span>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-semibold text-slate-800">
                                    {{ $data['title'] ?? 'Notifikasi' }}
                                </h3>

                                @if($isUnread)
                                    <span class="text-xs rounded-full bg-blue-100 text-blue-700 px-2 py-1">
                                        Belum dibaca
                                    </span>
                                @else
                                    <span class="text-xs rounded-full bg-green-100 text-green-700 px-2 py-1">
                                        Sudah dibaca
                                    </span>
                                @endif
                            </div>

                            <p class="text-sm text-slate-600 mt-1">
                                {{ $data['message'] ?? 'Tidak ada keterangan notifikasi.' }}
                            </p>

                            @if(!empty($data['event']))
                                <p class="text-xs text-slate-400 mt-2">
                                    Jenis: {{ $data['event'] }}
                                </p>
                            @endif

                            <p class="text-xs text-slate-400 mt-1">
                                {{ $notification->created_at?->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 md:justify-end">
                        @if($isUnread)
                            <form method="POST"
                                action="{{ route('admin.notifications.read', $notification->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="px-3 py-2 rounded-lg border border-blue-200 text-blue-700 text-xs font-semibold hover:bg-blue-50">
                                    Tandai Dibaca
                                </button>
                            </form>
                        @endif

                        <form method="POST"
                            action="{{ route('admin.notifications.destroy', $notification->id) }}"
                            onsubmit="return confirm('Yakin ingin menghapus notifikasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-3 py-2 rounded-lg border border-red-200 text-red-600 text-xs font-semibold hover:bg-red-50">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @empty
            <div class="p-10 text-center">
                <div class="text-4xl mb-3">🔔</div>
                <p class="font-semibold text-slate-700">Belum ada notifikasi</p>
                <p class="text-sm text-slate-500 mt-1">
                    Notifikasi yang masuk akan ditampilkan di halaman ini.
                </p>
            </div>
        @endforelse

        @if($notifications->hasPages())
            <div class="p-5">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

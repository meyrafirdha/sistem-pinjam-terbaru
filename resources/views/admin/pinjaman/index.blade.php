@extends('layouts.app')
@section('title', 'Kelola Pengajuan Pinjaman')

@section('content')
<div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
    <h1 class="text-xl font-semibold text-[#7a1f2b] mb-6">Kelola Pengajuan Pinjaman</h1>

    <div class="flex gap-2 mb-6 text-sm">
        <a href="{{ route('admin.pinjaman.index') }}"
            class="px-3 py-1.5 rounded-full border {{ !$status ? 'bg-[#7a1f2b] text-white border-[#7a1f2b]' : 'text-gray-600 border-gray-300' }}">
            Semua
        </a>
        <a href="{{ route('admin.pinjaman.index', ['status' => 'pending']) }}"
            class="px-3 py-1.5 rounded-full border {{ $status === 'pending' ? 'bg-[#7a1f2b] text-white border-[#7a1f2b]' : 'text-gray-600 border-gray-300' }}">
            Menunggu ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.pinjaman.index', ['status' => 'disetujui']) }}"
            class="px-3 py-1.5 rounded-full border {{ $status === 'disetujui' ? 'bg-[#7a1f2b] text-white border-[#7a1f2b]' : 'text-gray-600 border-gray-300' }}">
            Disetujui ({{ $counts['disetujui'] }})
        </a>
        <a href="{{ route('admin.pinjaman.index', ['status' => 'ditolak']) }}"
            class="px-3 py-1.5 rounded-full border {{ $status === 'ditolak' ? 'bg-[#7a1f2b] text-white border-[#7a1f2b]' : 'text-gray-600 border-gray-300' }}">
            Ditolak ({{ $counts['ditolak'] }})
        </a>
    </div>

    @if($pinjaman->isEmpty())
        <p class="text-gray-500 text-sm text-center py-8">Belum ada pengajuan pinjaman.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b border-gray-200">
                        <th class="py-2 pr-4">Tanggal</th>
                        <th class="py-2 pr-4">Anggota</th>
                        <th class="py-2 pr-4">Jumlah Pinjaman</th>
                        <th class="py-2 pr-4">Status</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pinjaman as $item)
                        <tr class="border-b border-gray-100">
                            <td class="py-3 pr-4">{{ $item->created_at->translatedFormat('d M Y') }}</td>
                            <td class="py-3 pr-4">
                                <div class="text-gray-800">{{ $item->user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $item->user->nip_nrp }}</div>
                            </td>
                            <td class="py-3 pr-4">Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}</td>
                            <td class="py-3 pr-4">
                                <span class="text-xs px-2 py-1 rounded-full border {{ $item->statusColor() }}">
                                    {{ $item->statusLabel() }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                <a href="{{ route('admin.pinjaman.show', $item) }}" class="text-[#7a1f2b] hover:underline">Tinjau</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $pinjaman->links() }}
        </div>
    @endif
</div>
@endsection

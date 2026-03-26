@extends('layouts.admin')

@section('title', 'Manajemen Pengaduan')

@section('content')
<div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-slate-800 text-xl">Daftar Semua Laporan</h3>
            <p class="text-slate-400 text-sm">Total terdapat {{ $laporan->total() }} pengaduan masuk.</p>
        </div>
        <select onchange="window.location.href=this.value" class="text-sm border-none bg-slate-50 rounded-xl focus:ring-2 focus:ring-blue-500 py-2 px-4 text-slate-600 font-bold">
            <option value="{{ route('admin.index') }}">Semua Status</option>
            <option value="{{ route('admin.index', ['search' => 'menunggu']) }}" {{ request('search') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="{{ route('admin.index', ['search' => 'proses']) }}" {{ request('search') == 'proses' ? 'selected' : '' }}>Proses</option>
            <option value="{{ route('admin.index', ['search' => 'selesai']) }}" {{ request('search') == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <div class="relative">
            <form action="{{ route('admin.index') }}" method="GET" class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari nama atau unit..." 
                    class="pl-10 pr-4 py-2 bg-slate-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-500 w-full md:w-64">
                
                <button type="submit" class="hidden text-transparent"></button>
            </form>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/50 text-slate-400 text-[10px] uppercase tracking-[0.15em] font-bold">
    <tr>
        <th class="px-8 py-4">
            <a href="{{ route('admin.index', ['sort' => 'nama', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="flex items-center gap-1 hover:text-blue-600 transition">
                Pelapor & Unit
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
            </a>
        </th>
        <th class="px-8 py-4">Isi Laporan</th>
        <th class="px-8 py-4 text-center">
            <a href="{{ route('admin.index', ['sort' => 'status', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="flex items-center justify-center gap-1 hover:text-blue-600 transition">
                Status
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
            </a>
        </th>
        <th class="px-8 py-4">
            <a href="{{ route('admin.index', ['sort' => 'created_at', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="flex items-center gap-1 hover:text-blue-600 transition">
                Tanggal
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
            </a>
        </th>
        <th class="px-8 py-4 text-right">Aksi</th>
    </tr>
</thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($laporan as $item)
                <tr class="hover:bg-slate-50/50 transition group">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center font-bold text-xs">
                                {{ substr($item->nama, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ $item->nama }}</p>
                                <p class="text-[10px] text-slate-400 font-medium">{{ $item->unit_lapor }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-sm text-slate-600 line-clamp-1 max-w-xs">{{ $item->detail_laporan }}</p>
                    </td>
                    <td class="px-8 py-6 text-center">
                        <span class="inline-block px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest
                            {{ $item->status == 'selesai' ? 'bg-emerald-100 text-emerald-600' : ($item->status == 'proses' ? 'bg-amber-100 text-amber-600' : 'bg-slate-100 text-slate-500') }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-sm text-slate-400 font-medium">
                        {{ $item->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition">
                            <a href="{{ route('admin.edit', $item->id) }}" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form action="{{ route('admin.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-500 hover:text-white transition shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-12 text-center text-slate-400 italic">Belum ada data laporan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-8 bg-slate-50/50 border-t border-slate-50">
        {{ $laporan->links() }}
    </div>
</div>
@endsection
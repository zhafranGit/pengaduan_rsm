@extends('layouts.admin')

@section('title', 'Detail & Update Laporan')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-blue-600 transition mb-6 font-bold text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Daftar
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                <h3 class="text-xl font-bold text-slate-800 mb-6">Isi Pengaduan</h3>
                
                <div class="space-y-6">
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Nama Pelapor</label>
                        <p class="text-slate-700 font-bold">{{ $laporan->nama }}</p>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Unit / Lokasi</label>
                        <p class="text-slate-700 font-bold">{{ $laporan->unit_lapor }}</p>
                    </div>

                    <div class="p-6 bg-blue-50/50 rounded-2xl border border-blue-100">
                        <label class="block text-[10px] font-extrabold text-blue-400 uppercase tracking-widest mb-2">Detail Laporan</label>
                        <p class="text-slate-700 leading-relaxed italic">"{{ $laporan->detail_laporan }}"</p>
                    </div>
                    <div class="bg-white p-4 rounded-[2.5rem] shadow-sm border border-slate-100">
        <label class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-4 ml-4 mt-2">Lampiran Foto Bukti</label>
        
        @if($laporan->foto)
            <div class="relative group cursor-zoom-in">
                <img src="{{ asset('storage/' . $laporan->foto) }}" 
                     alt="Bukti Laporan" 
                     class="w-full h-auto max-h-[500px] object-cover rounded-[2rem] transition duration-300 group-hover:brightness-90">
                
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ asset('storage/' . $laporan->foto) }}" target="_blank" class="bg-white/90 px-6 py-2 rounded-full text-sm font-bold text-slate-800 shadow-xl">
                        Lihat Foto Full Size
                    </a>
                </div>
            </div>
        @else
            <div class="w-full h-64 bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2rem] flex flex-col items-center justify-center text-slate-400">
                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-xs font-bold uppercase tracking-widest">Tidak ada lampiran foto</p>
            </div>
        @endif
    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 sticky top-24">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Update Status</h3>
                
                <form action="{{ route('admin.update', $laporan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-4">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Pilih Status Baru</label>
                        
                        <label class="flex items-center gap-3 p-4 rounded-2xl border cursor-pointer transition {{ $laporan->status == 'menunggu' ? 'bg-slate-50 border-slate-300 ring-2 ring-slate-100' : 'border-slate-100 hover:bg-slate-50' }}">
                            <input type="radio" name="status" value="menunggu" class="text-slate-600 focus:ring-slate-500" {{ $laporan->status == 'menunggu' ? 'checked' : '' }}>
                            <span class="text-sm font-bold text-slate-600">Menunggu</span>
                        </label>

                        <label class="flex items-center gap-3 p-4 rounded-2xl border cursor-pointer transition {{ $laporan->status == 'proses' ? 'bg-amber-50 border-amber-300 ring-2 ring-amber-100' : 'border-slate-100 hover:bg-amber-50' }}">
                            <input type="radio" name="status" value="proses" class="text-amber-600 focus:ring-amber-500" {{ $laporan->status == 'proses' ? 'checked' : '' }}>
                            <span class="text-sm font-bold text-amber-600">Proses</span>
                        </label>

                        <label class="flex items-center gap-3 p-4 rounded-2xl border cursor-pointer transition {{ $laporan->status == 'selesai' ? 'bg-emerald-50 border-emerald-300 ring-2 ring-emerald-100' : 'border-slate-100 hover:bg-emerald-50' }}">
                            <input type="radio" name="status" value="selesai" class="text-emerald-600 focus:ring-emerald-500" {{ $laporan->status == 'selesai' ? 'checked' : '' }}>
                            <span class="text-sm font-bold text-emerald-600">Selesai</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full mt-8 bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition-all active:scale-95 text-sm uppercase tracking-widest">
                        Simpan Status
                    </button>
                </form>
            </div>

            <div class="px-8 text-center">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Dibuat Pada:</p>
                <p class="text-xs text-slate-500 font-medium mt-1">{{ $laporan->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>

    </div>
</div>
@endsection
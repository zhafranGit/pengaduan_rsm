<div class="absolute top-5 right-5">
    @auth
        <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login Admin</a>
    @endauth
</div>

@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-light text-gray-800">Sampaikan Laporan Anda</h1>
        <p class="text-gray-500 mt-2">Laporan Anda akan diproses.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-xl">
            <p class="font-bold">Ups! Ada yang salah:</p>
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf <div class="mb-6">
                <label class="block text-sm font-medium text-blue-600 mb-1">Nama Pelapor</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 border-2" placeholder="Nama lengkap Anda">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-blue-600 mb-1">Unit Pelapor</label>
                <input type="text" name="unit_lapor" value="{{ old('unit_lapor') }}" class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 border-2" placeholder="Nama unit yang dilaporkan">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Detail Laporan</label>
                <textarea name="detail_laporan" rows="5" class="w-full px-4 py-3 rounded-xl bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 border-2" placeholder="Tuliskan detail lokasi, waktu, dan kejadian...">{{ old('detail_laporan') }}</textarea>
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">Lampiran Foto</label>
                <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition cursor-pointer">
                    <input type="file" name="foto" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="mt-1 text-sm text-gray-600">Klik atau seret foto ke sini</p>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-xl shadow-lg shadow-blue-200 transition duration-300 transform active:scale-95">
                Kirim Pengaduan
            </button>
        </form>
    </div>
</div>
@endsection
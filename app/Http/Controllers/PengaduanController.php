<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
public function index(Request $request)
{
    $status = $request->input('status');
    $query = \App\Models\Pengaduan::query();

    if ($status) {
        $query->where('status', $status);
    }

    $laporan = $query->latest()->paginate(6);
    
    return view('pengaduan.index', compact('laporan'));
}
public function show($id)
{
    $pengaduan = \App\Models\Pengaduan::findOrFail($id);
    return view('pengaduan.show', compact('pengaduan'));
}
public function updateStatus(Request $request, $id)
{
    $pengaduan = \App\Models\Pengaduan::findOrFail($id);
    $request->validate([
        'status' => 'required|in:menunggu,proses,selesai'
    ]);
    $pengaduan->update(['status' => $request->status]);
    return redirect()->back()->with('success', 'Status laporan berhasil diperbarui!');
}

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:100',
        'unit_lapor' => 'required|string',
        'detail_laporan' => 'required|min:10',
        'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048', // Opsional, max 2MB
    ]);

    // Logika simpan data dan upload foto
    if ($request->hasFile('foto')) {
            // Simpan foto ke folder 'public/pengaduans'
            $validated['foto'] = $request->file('foto')->store('pengaduans', 'public');
        }

    // simpan ke database
    Pengaduan::create($validated);
    
    return redirect()->back()->with('success', 'Laporan berhasil dikirim!');
}
// Menampilkan form edit
public function edit($id)
{
    $pengaduan = \App\Models\Pengaduan::findOrFail($id);
    return view('admin.edit', compact('pengaduan'));
}

// Memproses perubahan data
public function update(Request $request, $id)
{
    $pengaduan = \App\Models\Pengaduan::findOrFail($id);
    
    $request->validate([
        'nama' => 'required',
        'unit_lapor' => 'required',
        'detail_laporan' => 'required',
        'status' => 'required'
    ]);

    $pengaduan->update($request->all());

    return redirect()->route('pengaduan.index')->with('success', 'Laporan berhasil diperbarui!');
}

// Menghapus laporan
public function destroy($id)
{
    $pengaduan = \App\Models\Pengaduan::findOrFail($id);
    
    // Hapus foto dari storage jika ada
    if ($pengaduan->foto) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($pengaduan->foto);
    }
    
    $pengaduan->delete();

    return redirect()->route('pengaduan.index')->with('success', 'Laporan berhasil dihapus!');
}
}

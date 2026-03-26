<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function __construct()
{
    $this->middleware('auth');
}
    // Halaman Statistik Dashboard
   public function dashboard()
    {
        // Menghitung statistik untuk dashboard admin
        $total = Pengaduan::count();
        $menunggu = Pengaduan::where('status', 'menunggu')->count();
        $proses = Pengaduan::where('status', 'proses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();
        $terbaru = Pengaduan::latest()->take(5)->get();

        return view('admin.dashboard', compact('total', 'menunggu', 'proses', 'selesai', 'terbaru'));
    }

    // Tabel Semua Laporan untuk Admin
    public function index(Request $request)
    {
    // Ambil kata kunci dari input bernama 'search'
    $search = $request->input('search');
    $sort = $request->input('sort', 'created_at');
    $direction = $request->input('direction', 'desc');

    $validColumns = ['nama', 'unit_lapor', 'status', 'created_at'];
    if (!in_array($sort, $validColumns)) {
        $sort = 'created_at';
    }
    $laporan = \App\Models\Pengaduan::query()
        ->when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('unit_lapor', 'like', "%{$search}%")
                         ->orWhere('status', 'like', "%{$search}%")
                         ->orWhere('detail_laporan', 'like', "%{$search}%");
        })
        ->orderBy($sort, $direction)
        ->paginate(10)
        ->withQueryString(); // Agar saat pindah halaman, hasil pencarian tidak hilang

    return view('admin.index', compact('laporan', 'sort', 'direction'));
    }

    // Form Edit Status
    public function edit($id)
    {
        $laporan = Pengaduan::findOrFail($id);
        return view('admin.edit', compact('laporan'));
    }

    // Simpan Perubahan Status
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,proses,selesai',
        ]);

        $laporan = Pengaduan::findOrFail($id);
        $laporan->update(['status' => $request->status]);

        return redirect()->route('admin.index')->with('success', 'Status laporan berhasil diperbarui!');
    }

    // Hapus Laporan
    public function destroy($id)
    {
        $laporan = Pengaduan::findOrFail($id);
        $laporan->delete();

        return redirect()->route('admin.index')->with('success', 'Laporan berhasil dihapus dari sistem!');
    }
}
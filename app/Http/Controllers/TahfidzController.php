<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Tahfidz;
use App\Models\Surah;
use Illuminate\Http\Request;

class TahfidzController extends Controller
{
    // Menampilkan Form Input
    public function create()
    {
        // Mengambil semua data santri untuk dropdown
        $daftar_santri = Santri::orderBy('namaLengkap', 'asc')->get();
        $surah = Surah::all(); // Ini variabel yang dikirim ke Blade

        return view('admin.tahfidz.create', compact('daftar_santri', 'surah'));
    }

    // Menyimpan Data ke Database
    public function store(Request $request)
    {
        // 1. Ambil data surah terlebih dahulu untuk mendapatkan batas maksimal ayat
        $surah = Surah::findOrFail($request->surah_id);
        $maxAyat = $surah->jumlah_ayat; // Pastikan di tabel 'surah' ada kolom jumlah_ayat

        // 2. Validasi Data
        $request->validate([
            'santris_id'   => 'required|exists:santris,id',
            'surah_id'     => 'required|exists:surah,id',
            'tanggal'      => 'required|date',
            'ayat_mulai'   => 'required|integer|min:1',
            // Tambahkan logika max berdasarkan jumlah ayat surah
            'ayat_akhir'   => [
                'required',
                'integer',
                'gte:ayat_mulai',
                'max:' . $maxAyat // Validasi agar tidak melebihi jumlah ayat di surah
            ],
            'predikat'     => 'required|in:A,B,C,D',
            'tipe_setoran' => 'required|in:ziyadah,murojaah',
            'catatan'      => 'nullable|string',
        ], [
            // Custom Pesan Error (Opsional agar lebih user-friendly)
            'ayat_akhir.max' => "Gagal! Surah {$surah->nama_surah} hanya memiliki {$surah->jumlah_ayat} ayat.",
            'ayat_akhir.gte' => "Gagal! Ayat akhir tidak boleh lebih kecil dari ayat mulai.",
        ]);

        // 3. Simpan ke Database
        Tahfidz::create([
            'santris_id'   => $request->santris_id,
            'surah_id'     => $request->surah_id,
            'tanggal'      => $request->tanggal,
            'ayat_mulai'   => $request->ayat_mulai,
            'ayat_akhir'   => $request->ayat_akhir,
            'predikat'     => $request->predikat,
            'tipe_setoran' => $request->tipe_setoran,
            'catatan'      => $request->catatan,
            'input_by'     => auth()->id(),
        ]);

        return redirect()->route('admin.tahfidz')->with('success', 'Hafalan berhasil dicatat oleh ' . auth()->user()->name);
    }

    public function index(Request $request)
    {
        // Menggunakan query builder dengan eager loading agar efisien
        $query = Tahfidz::with(['santri', 'surah']);

        // 1. Filter berdasarkan Pencarian (Nama Lengkap atau NIS)
        if ($request->filled('search')) {
            $query->whereHas('santri', function($q) use ($request) {
                $q->where('namaLengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
            });
        }

        // 2. Filter berdasarkan Tanggal Spesifik
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // 3. Ambil data dengan urutan terbaru (berdasarkan tanggal dan jam input)
        // Menggunakan paginate agar tampilan tetap rapi (informasi-padat)
        $riwayat = $query->orderBy('tanggal', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(15)
                        ->withQueryString(); // Memastikan filter tetap aktif saat pindah halaman pagination

        return view('admin.tahfidz.index', compact('riwayat'));
    }

    public function destroy($id)
    {
        $riwayat = Tahfidz::findOrFail($id);
        $riwayat->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}

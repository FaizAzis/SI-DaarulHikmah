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

    // Menyimpan Data ke Database via Form Manual
    // Menyimpan Data ke Database via Form Manual
    public function store(Request $request)
    {
        // 1. Ambil data surah terlebih dahulu untuk mendapatkan batas maksimal ayat
        $surah = Surah::findOrFail($request->surah_id);
        $maxAyat = $surah->jumlah_ayat;

        // 2. Validasi Data Dasar
        $request->validate([
            'santris_id'   => 'required|exists:santris,id',
            'surah_id'     => 'required|exists:surah,id',
            'tanggal'      => 'required|date',
            'ayat_mulai'   => 'required|integer|min:1',
            'ayat_akhir'   => [
                'required',
                'integer',
                'gte:ayat_mulai',
                'max:' . $maxAyat
            ],
            'predikat'     => 'required|in:A,B,C,D',
            'tipe_setoran' => 'required|in:ziyadah,murojaah',
            'catatan'      => 'nullable|string',
        ], [
            'ayat_akhir.max' => "Gagal! Surah {$surah->nama_surah} hanya memiliki {$surah->jumlah_ayat} ayat.",
            'ayat_akhir.gte' => "Gagal! Ayat akhir tidak boleh lebih kecil dari ayat mulai.",
        ]);

        // =========================================================================
        // UPDATE LOGIKA: CEK DUPLIKAT KHUSUS ZIYADAH YANG SUDAH LULUS (PREDIKAT A / B)
        // =========================================================================
        if ($request->tipe_setoran === 'ziyadah') {
            $isDuplicate = Tahfidz::where('santris_id', $request->santris_id)
                ->where('surah_id', $request->surah_id)
                ->where('tipe_setoran', 'ziyadah')
                // KUNCI: Hanya tolak jika setoran Ziyadah sebelumnya sudah bernilai bagus (A atau B)
                // Jika sebelumnya bernilai C atau D (Maqbul/Remedial), maka BOLEH ditimpa/duplikat.
                ->whereIn('predikat', ['A', 'B'])
                ->where(function ($q) use ($request) {
                    $q->whereBetween('ayat_mulai', [$request->ayat_mulai, $request->ayat_akhir])
                      ->orWhereBetween('ayat_akhir', [$request->ayat_mulai, $request->ayat_akhir])
                      ->orWhere(function ($sub) use ($request) {
                          $sub->where('ayat_mulai', '<=', $request->ayat_mulai)
                              ->where('ayat_akhir', '>=', $request->ayat_akhir);
                      });
                })
                ->exists();

            if ($isDuplicate) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['ayat_mulai' => "Gagal! Rentang ayat ini sudah pernah disetorkan sebagai Ziyadah dengan hasil Lancar/Mumtaz (Predikat A/B). Untuk mengulang, silakan gunakan tipe setoran Murojaah."]);
            }
        }
        // =========================================================================

        // 3. Simpan ke Database jika lolos pemeriksaan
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

    public function importCsv(Request $request)
    {
        $request->validate([
            'file_tahfidz' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file_tahfidz');
        $handle = fopen($file->getRealPath(), "r");
        $header = fgetcsv($handle, 1000, ",");

        $sukses = 0;
        $gagal = 0;

        while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {

            $clean_row = array_map(function($value) {
                if ($value === null) return null;
                $cleaned = preg_replace('/[\x00-\x1F\x7F]/', '', $value);
                return trim($cleaned);
            }, $row);

            $nis          = isset($clean_row[0]) ? $clean_row[0] : null;
            $surah_id     = isset($clean_row[1]) ? $clean_row[1] : null;
            $tanggal      = isset($clean_row[2]) ? $clean_row[2] : null;
            $ayat_mulai   = isset($clean_row[3]) ? $clean_row[3] : null;
            $ayat_akhir   = isset($clean_row[4]) ? $clean_row[4] : null;
            $predikat     = isset($clean_row[5]) ? strtoupper($clean_row[5]) : null;
            $tipe_raw     = isset($clean_row[6]) ? strtolower($clean_row[6]) : null;

            // Penyelarasan ENUM database murojaah (dengan o)
            $tipe_setoran = ($tipe_raw === 'murajaah') ? 'murojaah' : $tipe_raw;
            $catatan      = isset($clean_row[7]) ? $clean_row[7] : '';

            $santri = Santri::where('nis', $nis)->first();

            if ($santri) {
                // =========================================================================
                // TAMBAHAN BARU: PROTEKSI DUPLIKAT KHUSUS ZIYADAH SAAT IMPORT CSV
                // =========================================================================
                if ($tipe_setoran === 'ziyadah') {
                    $isDuplicate = Tahfidz::where('santris_id', $santri->id)
                        ->where('surah_id', $surah_id)
                        ->where('tipe_setoran', 'ziyadah')
                        ->where(function ($q) use ($ayat_mulai, $ayat_akhir) {
                            $q->whereBetween('ayat_mulai', [$ayat_mulai, $ayat_akhir])
                              ->orWhereBetween('ayat_akhir', [$ayat_mulai, $ayat_akhir])
                              ->orWhere(function ($sub) use ($ayat_mulai, $ayat_akhir) {
                                  $sub->where('ayat_mulai', '<=', $ayat_mulai)
                                      ->where('ayat_akhir', '>=', $ayat_akhir);
                              });
                        })
                        ->exists();

                    if ($isDuplicate) {
                        $gagal++; // Abaikan baris ini, lempar ke penghitung kegagalan
                        continue;
                    }
                }
                // =========================================================================

                Tahfidz::create([
                    'santris_id'   => $santri->id,
                    'surah_id'     => $surah_id,
                    'tanggal'      => $tanggal,
                    'ayat_mulai'   => $ayat_mulai,
                    'ayat_akhir'   => $ayat_akhir,
                    'predikat'     => $predikat,
                    'tipe_setoran' => $tipe_setoran,
                    'catatan'      => $catatan,
                    'input_by'     => auth()->id(),
                ]);
                $sukses++;
            } else {
                $gagal++;
            }
        }
        fclose($handle);

        if ($gagal > 0) {
            return redirect()->back()->with('success', "Proses selesai. Berhasil mengimport $sukses data. Ada $gagal data baris dilewati (NIS tidak ada / Terjadi Duplikasi Ziyadah).");
        }

        return redirect()->back()->with('success', "Sip! Sebanyak $sukses baris data riwayat tahfidz berhasil diimport.");
    }
}

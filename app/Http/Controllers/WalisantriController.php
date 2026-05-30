<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Tahfidz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class WalisantriController extends Controller
{
    public function index()
    {
        // 1. Ambil data santri yang terhubung dengan akun Wali Santri yang sedang login
        // Catatan: Sesuaikan relasi user ke santri di model kamu (misal: wali memiliki santri)
        // Sebagai contoh aman, kita ambil santri pertama yang dibimbing (atau berdasarkan session/id wali)
        // Ambil santri aktif yang kolom wali_id / user_id nya cocok dengan ID user yang sedang login
        $santri = Santri::where('statusSantri', 'aktif')
                        ->where('user_id', auth()->id()) // Ganti 'user_id' sesuai nama kolom di tabel santris-mu (misal: 'wali_id')
                        ->first();

        // Jika santri tidak ditemukan, hentikan agar tidak eror kosong
        if (!$santri) {
            return view('user.dashboard', [
                'santri'          => null,
                'status_kondisi'  => 'Aman',
                'frekuensi'       => 0,
                'total_ayat'      => 0,
                'skor_numerik'    => 0,
                'riwayat'         => collect([]) // Cukup collection kosong untuk ringkasan agenda bawah
            ]);
        }

        // JALUR NORMAL: Hitung statistik 30 hari terakhir khusus anak ini
        $periodeEvaluasi = Carbon::now()->subDays(30);

        $metrik = Tahfidz::select(
                DB::raw('COUNT(id) as frekuensi_setoran'),
                DB::raw('SUM(ayat_akhir - ayat_mulai + 1) as total_volume_ayat'),
                DB::raw("AVG(CASE
                    WHEN predikat = 'A' THEN 4
                    WHEN predikat = 'B' THEN 3
                    WHEN predikat = 'C' THEN 2
                    WHEN predikat = 'D' THEN 1
                    ELSE 0 END) as rata_rata_skor")
            )
            ->where('santris_id', $santri->id)
            ->where('tanggal', '>=', $periodeEvaluasi)
            ->first();

        $frekuensi   = $metrik->frekuensi_setoran ?? 0;
        $totalAyat   = $metrik->total_volume_ayat ?? 0;
        $skorNumerik = $metrik->rata_rata_skor ? round($metrik->rata_rata_skor, 2) : 0;

        // Threshold Klasifikasi Kondisi (Sesuai Rumusan Masalah & Batasan Masalah)
        $statusKondisi = ($frekuensi < 6 || $skorNumerik < 2.5) ? 'Kritis' : 'Aman';

        // Ambil 3 data riwayat terbaru saja sebagai preview di dashboard bawah
        $riwayatPreview = Tahfidz::with(['surah'])
            ->where('santris_id', $santri->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('user.dashboard', [
            'santri'         => $santri,
            'status_kondisi' => $statusKondisi,
            'frekuensi'      => $frekuensi,
            'total_ayat'     => $totalAyat,
            'riwayat'        => $riwayatPreview
        ]);
    }
    public function tahfidz()
    {
        $user = Auth::user();
        $santri = $user->santri;

        // JALUR AMAN: Jika anak kosong, kirim Paginator tiruan berkapasitas 0 agar komponen blade tidak crash
        if (!$santri) {
            return view('user.tahfidz.index', [
                'santri'  => null,
                'riwayat' => new LengthAwarePaginator([], 0, 15)
            ]);
        }

        // JALUR NORMAL: Tarik riwayat asli terpaginasi 15 data per halaman
        $riwayat = Tahfidz::with(['surah', 'penginput'])
            ->where('santris_id', $santri->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('user.tahfidz.index', [
            'santri'  => $santri,
            'riwayat' => $riwayat
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Tahfidz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InsightController extends Controller
{
    public function index()
    {
        // 1. Batasi penarikan data historis 30 hari terakhir (Sesuai Batasan Masalah)
        $periodeEvaluasi = Carbon::now()->subDays(30);

        // 2. Agregasi Data Mentah ke Fitur Numerik Klastering
        $metrikSantri = Tahfidz::select('santris_id',
                DB::raw('COUNT(id) as frekuensi_setoran'),
                // Rumus matematika hitung volume ayat kumulatif
                DB::raw('SUM(ayat_akhir - ayat_mulai + 1) as total_volume_ayat'),
                // Konversi predikat huruf ke bobot angka untuk dicari rata-ratanya
                DB::raw("AVG(CASE
                    WHEN predikat = 'A' THEN 4
                    WHEN predikat = 'B' THEN 3
                    WHEN predikat = 'C' THEN 2
                    WHEN predikat = 'D' THEN 1
                    ELSE 0 END) as rata_rata_skor")
            )
            ->where('tanggal', '>=', $periodeEvaluasi)
            ->groupBy('santris_id')
            ->get()
            ->keyBy('santris_id');

        // 3. Ambil semua data master santri aktif
        $daftarSantri = Santri::where('statusSantri', 'aktif')->get();

        $kelompokKritis = [];
        $kelompokAman = [];

        foreach ($daftarSantri as $santri) {
            $id = $santri->id;

            // Kondisi jika santri sama sekali tidak menyetor dalam 30 hari
            if (!isset($metrikSantri[$id])) {
                $santri->frekuensi = 0;
                $santri->total_ayat = 0;
                $santri->skor_nilai = 0;
                $santri->kesimpulan_masalah = 'Absen sepenuhnya dari setoran (Tidak Aktif).';
                $kelompokKritis[] = $santri;
                continue;
            }

            $dataLog = $metrikSantri[$id];
            $santri->frekuensi = $dataLog->frekuensi_setoran;
            $santri->total_ayat = $dataLog->total_volume_ayat;
            $santri->skor_nilai = round($dataLog->rata_rata_skor, 2);

            // LOGIKA EKSPLISIT THRESHOLD (Threshold Classifier)
            // Kritis jika: Frekuensi < 6 kali sebulan ATAU rata-rata nilai di bawah B (skor < 2.5)
            if ($santri->frekuensi < 6 || $santri->skor_nilai < 2.5) {
                $santri->kesimpulan_masalah = $santri->frekuensi < 6
                    ? 'Intensitas setoran sangat rendah (Jarang hadir).'
                    : 'Kualitas kelancaran hafalan lemah (Dominan C/D).';
                $kelompokKritis[] = $santri;
            } else {
                $kelompokAman[] = $santri;
            }
        }

        // Kalkulasi persentase rasio untuk widget ringkasan atas
        $totalSantriAktif = count($daftarSantri);
        $rasioKritis = $totalSantriAktif > 0 ? round((count($kelompokKritis) / $totalSantriAktif) * 100) : 0;

        // =========================================================================
        // TAMBAHAN BARU: KALKULASI DATA WIDGET STATISTIK PONDOK (MACRO METRICS)
        // =========================================================================
        $totalSetoranKolektif = 0;
        $totalAyatKolektif = 0;
        $totalSkorKolektif = 0;
        $jumlahSantriAktifSetor = count($metrikSantri); // Hanya santri yang memiliki riwayat setoran 30 hari terakhir

        foreach ($metrikSantri as $metrik) {
            $totalSetoranKolektif += $metrik->frekuensi_setoran;
            $totalAyatKolektif += $metrik->total_volume_ayat;
            $totalSkorKolektif += $metrik->rata_rata_skor;
        }

        // Hitung nilai rata-rata makro (mengantisipasi pembagian dengan nol menggunakan ternary)
        $rataFrekuensiPondok = $jumlahSantriAktifSetor > 0 ? round($totalSetoranKolektif / $jumlahSantriAktifSetor, 1) : 0;
        $rataAyatPondok      = $jumlahSantriAktifSetor > 0 ? round($totalAyatKolektif / $jumlahSantriAktifSetor) : 0;
        $rataSkorPondok      = $jumlahSantriAktifSetor > 0 ? round($totalSkorKolektif / $jumlahSantriAktifSetor, 2) : 0;

        // Pemetaan kembali skor angka kumulatif ke dalam Predikat Huruf untuk visualisasi Widget
        $predikatPondok = 'D';
        if ($rataSkorPondok >= 3.5) {
            $predikatPondok = 'A';
        } elseif ($rataSkorPondok >= 2.8) {
            $predikatPondok = 'B';
        } elseif ($rataSkorPondok >= 1.8) {
            $predikatPondok = 'C';
        }

        // Kembalikan view beserta semua variabel penunjang widget
        return view('admin.SmartInsight.index', [
            'santri_kritis'   => $kelompokKritis,
            'santri_aman'     => $kelompokAman,
            'total_aktif'     => $totalSantriAktif,
            'rasio_kritis'    => $rasioKritis,

            // Variabel baru penyuplai widget statistik
            'total_ayat_all'  => $totalAyatKolektif,
            'rata_frekuensi'  => $rataFrekuensiPondok,
            'rata_ayat'       => $rataAyatPondok,
            'rata_skor_huruf' => $predikatPondok
        ]);
    }
}

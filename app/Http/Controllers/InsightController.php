<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use Illuminate\Http\Request;

class InsightController extends Controller
{
    public function index()
    {
        // Eager loading tahfidzs untuk menghindari N+1 query
        $santris = Santri::with('tahfidzs')->get();
        $insightData = [];

        foreach ($santris as $s) {
            // Frekuensi setoran bulan ini
            $currentMonthCount = $s->tahfidzs()->whereMonth('created_at', now()->month)->count();

            // Rata-rata frekuensi historis (bulan-bulan sebelumnya)
            $avgHistoryCount = $s->tahfidzs()
                                 ->whereMonth('created_at', '!=', now()->month)
                                 ->count() / max(1, $s->tahfidzs()->selectRaw('DISTINCT MONTH(created_at)')->count());

            // Penentuan Status Klasifikasi
            if ($currentMonthCount < ($avgHistoryCount * 0.4)) {
                $status = 'Critical';
                $recommendation = 'Jadwalkan pertemuan mendalam dengan wali santri.';
            } elseif ($currentMonthCount < ($avgHistoryCount * 0.75)) {
                $status = 'Warning';
                $recommendation = 'Guru pendamping perlu memberikan motivasi ekstra.';
            } else {
                $status = 'On Track';
                $recommendation = 'Pertahankan ritme setoran saat ini.';
            }

            $insightData[] = [
                'nama' => $s->namaLengkap,
                'kelas' => $s->kelas,
                'current_freq' => $currentMonthCount,
                'avg_freq' => round($avgHistoryCount, 1),
                'status' => $status,
                'recommendation' => $recommendation
            ];
        }

        // Menghitung ringkasan untuk card
        $countOnTrack = collect($insightData)->where('status', 'On Track')->count();
        $countWarning = collect($insightData)->where('status', 'Warning')->count();
        $countCritical = collect($insightData)->where('status', 'Critical')->count();

        return view('admin.SmartInsight.index', compact('insightData', 'countOnTrack', 'countWarning', 'countCritical'));
    }
}

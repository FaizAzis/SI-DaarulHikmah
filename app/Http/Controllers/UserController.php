<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function tahfidz()
    {
        $user = Auth::user();

        // Memastikan relasi santri ada
        $santri = $user->santri;

        if (!$santri) {
            return redirect()->back()->with('error', 'Data santri belum ditautkan.');
        }

        // Ambil riwayat hafalan khusus anak tersebut
        $riwayat = $santri->tahfidzs()->latest()->paginate(10);

        return view('user.tahfidz.index', compact('santri', 'riwayat'));
    }
}

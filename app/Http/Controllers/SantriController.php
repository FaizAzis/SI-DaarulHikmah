<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Tahfidz;
use App\Models\User;
use Illuminate\Http\Request;
use App\Imports\SantriImport;
use Maatwebsite\Excel\Facades\Excel;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil daftar angkatan unik untuk isi dropdown filter
        $list_angkatan = Santri::select('angkatan')
                            ->distinct()
                            ->orderBy('angkatan', 'desc')
                            ->pluck('angkatan');

        // 2. Mulai query data santri
        $query = Santri::query();

        // Logika Filter Pencarian (Nama atau NIS)
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('namaLengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
            });
        }

        // Logika Filter Angkatan
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        // 3. Eksekusi query dengan pagination dan tetap membawa parameter filter di URL
        $santris = $query->latest()->paginate(10);

        return view('admin.dataSantri.index', compact('santris', 'list_angkatan'));
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'namaLengkap' => 'required|string|max:255',
            'kelas' => 'required|string',
            'angkatan' => 'required|integer',
            'nis' => 'required|string|unique:santris,nis',
            'jenisKelamin' => 'required|in:L,P',
            'tempatLahir' => 'required|string',
            'tanggalLahir' => 'required|date',
            'alamat' => 'required|string',
            'tahunMasuk' => 'required|integer',
        ]);

        \App\Models\Santri::create($validated);

        return redirect()->back()->with('success', 'Data santri berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        // Validasi
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            // field lainnya...
        ]);

        $santri = Santri::findOrFail($id);
        $oldUserId = $santri->user_id; // Digunakan agar tidak undefined

        $santri->update($validated);

        if ($request->filled('user_id')) {
            User::where('id', $request->user_id)->update([
                // Tetap simpan ID santri, bukan namaLengkap
                'santris_id' => $santri->id
            ]);

            if ($oldUserId && $oldUserId != $request->user_id) {
                User::where('id', $oldUserId)->update([
                    'santris_id' => null
                ]);
            }

        }

        return redirect()->route('admin.dataSantri')->with('success', 'Berhasil!');
    }


    public function destroy($id)
    {
        $santri = \App\Models\Santri::findOrFail($id);
        $santri->delete();
        return redirect()->back()->with('success', 'Data santri berhasil dihapus');
    }

    public function edit($id)
    {
        $santri = \App\Models\Santri::findOrFail($id);
        $users = \App\Models\User::role('guest')->get();
        return view('admin.dataSantri.edit', compact('santri','users'));
    }


    public function importCsv(Request $request)
{
    try {
        Excel::import(new SantriImport, $request->file('file_csv'));
        return back()->with('success', 'Berhasil!');
    } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
         $failures = $e->failures();
         dd($failures); // Ini akan menampilkan di baris mana yang error
    } catch (\Exception $e) {
         dd($e->getMessage()); // Ini akan menampilkan error database/sistem
    }
}

}



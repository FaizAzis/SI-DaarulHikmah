<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Imports\UserImport;
use Maatwebsite\Excel\Facades\Excel;

class AccountManagerController extends Controller
{
    public function index()
{
    // Mengambil user dengan eager loading roles agar tidak berat (N+1 Problem)
    $users = User::with('roles')
                 ->where('id', '!=', auth()->id())
                 ->paginate(10);

    return view('admin.accounts.index', compact('users'));
}

public function store(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'role'     => 'required|exists:roles,name', // Validasi ke tabel roles Spatie
    ]);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
    ]);

    // Menugaskan role menggunakan method Spatie
    $user->assignRole($request->role);

    return redirect()->back()->with('success', "Akun {$user->name} berhasil dibuat!");
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role'  => 'required|exists:roles,name',
    ]);

    $user->update([
        'name'  => $request->name,
        'email' => $request->email,
    ]);

    if ($request->filled('password')) {
        $user->update(['password' => \Illuminate\Support\Facades\Hash::make($request->password)]);
    }

    // Mengganti role lama dengan yang baru menggunakan method Spatie
    $user->syncRoles([$request->role]);

    return redirect()->back()->with('success', 'Data akun berhasil diperbarui!');
}

    public function import(Request $request)
    {
        // Validasi file
        $request->validate([
            'file_csv' => 'required|mimes:csv,txt,xlsx|max:2048'
        ], [
            'file_csv.required' => 'Silahkan pilih file terlebih dahulu.',
            'file_csv.mimes'    => 'Format file harus CSV atau Excel.'
        ]);

        try {
            // Eksekusi Import
            Excel::import(new UserImport, $request->file('file_csv'));

            return redirect()->back()->with('success', 'Data akun berhasil diimport secara massal!');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMsg = "Gagal di baris: ";
            foreach ($failures as $failure) {
                $errorMsg .= $failure->row() . " (" . implode(", ", $failure->errors()) . ") ";
            }
            return redirect()->back()->withErrors(['import_error' => $errorMsg]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['import_error' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }
}

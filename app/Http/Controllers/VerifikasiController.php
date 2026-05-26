<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VerifPetugas;
use App\Models\Camp; // Pastikan untuk mengimpor model Camp
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class VerifikasiController extends Controller
{
    public function index()
    {
        $users = VerifPetugas::all(); // Retrieve all users
        return view('verifikasi-petugas', compact('users')); // Kirim data pengguna ke view
    }

    // Menampilkan profil pengguna berdasarkan ID
    public function show($id_user)
    {
        $user = VerifPetugas::findOrFail($id_user); // Cari pengguna berdasarkan ID
        $camps = Camp::all(); // Ambil semua data camp dari database

        return view('profile', compact('user', 'camps')); // Kirim data pengguna dan camp ke view profil
    }

    // Mengubah status verifikasi pengguna menjadi "diterima"
    public function verify($id_user)
    {
        // Find the user by id_user
        $user = VerifPetugas::findOrFail($id_user);
        
        // Update the status to 'diterima'
        $user->status_pengajuan = 'diterima'; // Change the status as needed
        $user->tanggal_verifikasi = now()->format('Y-m-d'); // Store only the date
        $user->save(); // Save changes to the database
    
        // Redirect back with a success message
        return redirect()->route('verif')->with('success', 'Petugas berhasil diverifikasi.');
    }

    // Mengubah status verifikasi pengguna menjadi "ditolak"
    public function reject($id_user)
    {
        // Find the user by id_user
        $user = VerifPetugas::findOrFail($id_user);
        
        // Update the status to 'ditolak'
        $user->status_pengajuan = 'ditolak'; // Change the status as needed
        $user->tanggal_verifikasi = null;
        $user->save(); // Save changes to the database

        // Redirect back with a success message
        return redirect()->route('verif')->with('success', 'Petugas berhasil ditolak.');
    }

    // Mengupdate camp pengguna
    public function updateCamp(Request $request, $id_user)
    {
        // Validasi input
        $request->validate([
            'camp_id' => 'required|exists:camps,id_camp', // Pastikan ID camp valid
        ]);

        $user = VerifPetugas::findOrFail($id_user); // Cari pengguna berdasarkan ID
        $user->camp_id_camp = $request->input('camp_id'); // Update camp ID
        $user->save(); // Simpan perubahan ke database

        // Redirect kembali dengan pesan sukses
        return redirect()->route('profile', $id_user)->with('success', 'Camp berhasil diperbarui.');
    }
}

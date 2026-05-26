<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ListPetugas;
use App\Models\DaftarCamp;
use Illuminate\Support\Facades\DB;


class ListPetugasController extends Controller
{
    public function index(Request $request)
    {
        // Fetch all camps for the filter
        $camps = DaftarCamp::all();
    
        // Fetch verified staff
        $users = ListPetugas::where('status_pengajuan', 'diterima')->get();
    
        return view('listpetugas', compact('users', 'camps'));
    }
    
    
    
    // Menampilkan profil pengguna berdasarkan ID
    public function show($id_user)
    {
        // Mengambil pengguna berdasarkan ID
        $user = ListPetugas::findOrFail($id_user);
        
        // Mengembalikan view dengan data pengguna
        return view('profile', [
            'user' => $user,
            'redirect' => url()->previous()
        ]);
    }
}

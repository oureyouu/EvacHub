<?php

namespace App\Http\Controllers;

use App\Models\Camp;
use Illuminate\Http\Request;

class EditUserController extends Controller
{
    public function showForm()
    {
        // Ambil semua camp dari database
        $camps = DaftarCamp::all();

        // Kembalikan view dengan variabel $camps
        return view('profile', compact('camps'));
    }
}

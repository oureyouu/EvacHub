<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        // Validate the form input
        $request->validate([
            'nama_user' => 'required|string|max:255',
            'email_user' => 'required|string|email|max:255|unique:user,email_user',
            'nomortelepon_user' => 'required|string|max:20',
            'alamat_user' => 'required|string|max:255',
            'nik_user' => 'required|string|max:20|unique:user,nik_user',
            'tanggal_lahir_user' => 'required|date',
            'password_user' => 'required|string|min:8',
            'jenis_kelamin_user' => 'required|string',
        ]);


        // Create new user
        User::create([
            'nama_user' => $request->nama_user,
            'email_user' => $request->email_user,
            'nomortelepon_user' => $request->nomortelepon_user,
            'alamat_user' => $request->alamat_user,
            'nik_user' => $request->nik_user,
            'tanggal_lahir_user' => $request->tanggal_lahir_user,
            'password_user' => Hash::make($request->password_user), // Hash password for security
            'jenis_kelamin_user' => $request->jenis_kelamin_user,
        ]);

        // Redirect or return response
        return redirect()->route('login')->with('success', 'Registration successful!');
    }

    

}


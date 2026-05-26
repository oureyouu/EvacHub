<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Import User model
use App\Models\Admin; // Import Admin model
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Initialize $user variable
        $user = null;

        // Check if email contains 'petugas'
        if (strpos($request->email, 'petugas') !== false) {
            // Query the user table
            $user = User::where('email_user', $request->email)
                        ->where('status_pengajuan', 'diterima') // Ensure status is 'diterima'
                        ->first();

            // Check if user exists and verify the bcrypt password
            if ($user && Hash::check($request->password, $user->password_user)) {
                return redirect()->route('dashboard-petugas');
            } 
        } 
        // Check if email contains 'admin'
        elseif (strpos($request->email, 'admin') !== false) {
            // Query the admin table
            $user = Admin::where('email', $request->email)->first();

            // Check if admin exists and verify the password with SHA-256
            if ($user && hash('sha256', $request->password) === $user->password) {
                return redirect()->route('dashboard-admin');
            }
        }

        // If credentials are invalid
        return back()->with('error', 'Invalid credentials.');}
    }
    
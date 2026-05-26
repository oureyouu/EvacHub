<?php

namespace App\Http\Controllers;

use App\Models\CariPengungsi; // Make sure this is correctly imported
use Illuminate\Http\Request;

class CariPengungsiController extends Controller
{
    public function index(Request $request)
    {
        // Initialize variable for search results
        $pengungsi = null; 
        $showNotFoundMessage = false; // Add a variable to track if the message should be shown
        
        // Check if 'nik' exists in the request and is not empty
        if ($request->has('nik') && !empty($request->input('nik'))) {
            $nik = $request->input('nik');
            // Search based on the NIK and get the first match
            $pengungsi = CariPengungsi::where('nik_pengungsi', $nik)->first();
    
            // If no pengungsi found, set the message variable to true
            if (!$pengungsi) {
                $showNotFoundMessage = true;
            }
        }

        // Pass the 'activePage' for navbar highlighting
        return response()
            ->view('caripengungsi', [
                'pengungsi' => $pengungsi,
                'showNotFoundMessage' => $showNotFoundMessage,
                'activePage' => 'caripengungsi'  // Set activePage here
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }
}

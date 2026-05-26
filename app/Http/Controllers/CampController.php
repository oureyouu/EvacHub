<?php

namespace App\Http\Controllers;

use App\Models\Camp;
use Illuminate\Http\Request;

class CampController extends Controller
{
    public function showCamps()
    {
        $camps = Camp::all(); // Fetch all camp data from the database
        return view('maps-a', compact('camps')); // Pass the data to the view
    }
    
}    
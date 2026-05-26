<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bencana;
use Illuminate\Http\JsonResponse;

class BencanaController extends Controller
{
    public function create()
    {
        return view('create-bencana');
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'nama_bencana' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'magnitudo' => 'required|numeric',
            'kedalaman' => 'required|numeric',
            'ketinggian' => 'required|numeric',
            'status' => 'required|string|max:255',
            'tanggal_terjadi' => 'required|date',
            'deskripsi' => 'nullable|string',
            'tanggal_selesai' => 'nullable|date',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
        ]);

        // Create new disaster entry
        Bencana::create($request->all());

        return redirect()->route('bencana.create')->with('success', 'Bencana added successfully!');
    }

    public function index()
    {
        $bencana = Bencana::all();
        return view('daftar_bencana', compact('bencana'));
    }

    public function show($id_bencana)
    {
        $bencana = Bencana::findOrFail($id_bencana);
        return response()->json($bencana);
    }

    public function edit($id_bencana)
    {
        $bencana = Bencana::findOrFail($id_bencana);
        return view('edit-bencana', compact('bencana'));
    }

    public function update(Request $request, $id_bencana)
    {
        // Validate input
        $request->validate([
            'nama_bencana' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'magnitudo' => 'required|numeric',
            'kedalaman' => 'required|numeric',
            'ketinggian' => 'required|numeric',
            'status' => 'required|string|max:255',
            'tanggal_terjadi' => 'required|date',
            'deskripsi' => 'nullable|string',
            'tanggal_selesai' => 'nullable|date',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
        ]);

        // Update disaster entry
        $bencana = Bencana::findOrFail($id_bencana);
        $bencana->update($request->all());

        return redirect()->route('bencana.index')->with('success', 'Bencana updated successfully!');
    }

    public function destroy($id_bencana)
    {
        $bencana = Bencana::findOrFail($id_bencana);
        $bencana->delete();

        return redirect()->route('bencana.index')->with('success', 'Bencana deleted successfully!');
    }

    // Optional: Method to get all disasters as JSON
    public function getAllAsJson(): JsonResponse
    {
        $bencana = Bencana::all();
        return response()->json($bencana);
    }
}

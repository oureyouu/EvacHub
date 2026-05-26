<?php

namespace App\Http\Controllers;


use App\Models\Pengungsi;
use App\Models\Camp;
use App\Models\Bencana;
use Illuminate\Http\Request;

class PengungsiController extends Controller
{
    // Display form for adding a new Pengungsi
    public function create()
    {
        $camps = Camp::all(); // Mengambil semua data camp
        $bencanaList = Bencana::all(); // Mengambil semua data bencana
    
        // Mengirim data ke view
        return view('addpengungsi', compact('camps', 'bencanaList'));
    }
    

    // Store the form data in the database
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengungsi' => 'required|string|max:255',
            'jenis_kelamin_pengungsi' => 'required',
            'nik_pengungsi' => 'required|string|max:16',
            'usia_pengungsi' => 'required|integer',
            'alamat_pengungsi' => 'required|string',
            'kondisi_kesehatan_pengungsi' => 'required',
            'tanggal_mengungsi' => 'required|date',
            'camp_id_camp' => 'required|exists:camps,id_camp',
            'bencana_id_bencana' => 'required|exists:bencana,id_bencana',
        ]);

        // Menyimpan data pengungsi baru
        Pengungsi::create([
            'nama_pengungsi' => $request->nama_pengungsi,
            'jenis_kelamin_pengungsi' => $request->jenis_kelamin_pengungsi,
            'nik_pengungsi' => $request->nik_pengungsi,
            'usia_pengungsi' => $request->usia_pengungsi,
            'alamat_pengungsi' => $request->alamat_pengungsi,
            'kondisi_kesehatan_pengungsi' => $request->kondisi_kesehatan_pengungsi,
            'tanggal_mengungsi' => $request->tanggal_mengungsi,
            'camp_id_camp' => $request->camp_id_camp,
            'bencana_id_bencana' => $request->bencana_id_bencana,
        ]);

        // Redirect ke halaman daftar pengungsi setelah data disimpan
        return redirect()->route('pengungsi.index')->with('success', 'Pengungsi berhasil ditambahkan');
    }



    // List all pengungsi
    public function index()
    {
        // Mengambil semua data pengungsi beserta nama camp dan bencana terkait
        $pengungsi = Pengungsi::with('camp')->get();

        // Mengirim data pengungsi ke view daftar pengungsi
        return view('daftarpengungsi', compact('pengungsi'));
    }


    public function getCampsByBencana($bencana_id)
    {
        // Mengambil daftar camp berdasarkan bencana yang dipilih
        $camps = Camp::where('bencana_id_bencana', $bencana_id)->get();
        
        // Mengembalikan data dalam format JSON
        return response()->json($camps);
    }

    public function edit($id_pengungsi)
    {
        // Mengambil data pengungsi berdasarkan id
        $pengungsi = Pengungsi::findOrFail($id_pengungsi);
        $camps = Camp::all();  // Mengambil data camps untuk dropdown
        $bencanaList = Bencana::all();  // Mengambil data bencana untuk dropdown

        // Mengarahkan ke view edit_pengungsi dengan data pengungsi
        return view('editpengungsi', compact('pengungsi', 'camps', 'bencanaList'));
    }

    public function update(Request $request, $id_pengungsi)
    {
        $request->validate([
            'nama_pengungsi' => 'required|string|max:255',
            'jenis_kelamin_pengungsi' => 'required',
            'nik_pengungsi' => 'required|string|max:16',
            'usia_pengungsi' => 'required|integer',
            'alamat_pengungsi' => 'required|string',
            'kondisi_kesehatan_pengungsi' => 'required',
            'tanggal_mengungsi' => 'required|date',
            'camp_id_camp' => 'required|exists:camps,id_camp',
            'bencana_id_bencana' => 'required|exists:bencana,id_bencana',
        ]);

        // Mengupdate data pengungsi berdasarkan id
        $pengungsi = Pengungsi::findOrFail($id_pengungsi);
        $pengungsi->update($request->all());

        // Redirect ke halaman daftar pengungsi dengan pesan sukses
        return redirect()->route('pengungsi.index')->with('success', 'Pengungsi berhasil diperbarui');
    }

    public function destroy($id_pengungsi)
    {
        // Menghapus data pengungsi berdasarkan id
        $pengungsi = Pengungsi::findOrFail($id_pengungsi);
        $pengungsi->delete();

        // Redirect ke halaman daftar pengungsi dengan pesan sukses
        return redirect()->route('pengungsi.index')->with('success', 'Pengungsi berhasil dihapus');
    }

    // Fungsi untuk menampilkan daftar camp
        // Menampilkan daftar camp dengan bencana
    public function daftarCamp()
    {
        // Ambil semua camp beserta relasi bencana
        $camps = Camp::with('bencana')->get();
        
        // Kirim data camp ke view daftarcamp.blade.php
        return view('daftarcamp', compact('camps'));
    }

    // Fungsi-fungsi lain seperti create, store, index, dll.
    public function show($id_pengungsi)
    {
        // Mengambil data pengungsi berdasarkan ID, beserta relasi dengan camp dan bencana
        $pengungsi = Pengungsi::with('camp', 'bencana')->findOrFail($id_pengungsi);

        // Mengarahkan ke view biodata pengungsi dengan data pengungsi
        return view('biodatapengungsi', compact('pengungsi'));
    }

}



<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use App\Models\Camp;
use App\Models\Bencana;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\LaporanStoreRequest;
use App\Http\Requests\LaporanUpdateRequest;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        
        // Modify the query to handle search
        $laporans = Laporan::where('judul', 'LIKE', "%{$search}%")->paginate(10);
        
        return view('laporan.index', compact('laporans', 'search'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('laporan.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(LaporanStoreRequest $request): RedirectResponse // Gunakan tipe pengembalian ini
    {
        // Validasi data
        $data = $request->validated();

        // Ambil user berdasarkan user_user_id yang diinputkan
        $user = User::find($request->input('user_user_id'));

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        // Dapatkan camp_id dari user yang bersangkutan
        $camp = $user->camp;

        // Periksa apakah camp ada
        if (!$camp) {
            return redirect()->back()->with('error', 'Camp not found for this user');
        }

        // Dapatkan bencana_id dari camp yang terkait
        $bencana = $camp->bencana;

        // Periksa apakah bencana ada
        if (!$bencana) {
            return redirect()->back()->with('error', 'Bencana not found for this camp');
        }

        // Tambahkan camp_id dan bencana_id ke data yang akan disimpan
        $data['camp_camp_id'] = $camp->id_camp;
        $data['bencana_id_bencana'] = $bencana->id_bencana;

        // Cek apakah ada file gambar yang di-upload
        if ($request->hasFile('gambar_laporan')) {
            // Simpan gambar di folder 'public/berita' dan dapatkan path-nya
            $file = $request->file('gambar_laporan')->store('laporan', 'public');
        } else {
            $file = null; // Atau bisa berikan nilai default jika diperlukan
        }

        // Simpan data laporan
        Laporan::create($data);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan created successfully.');
    }
 

    public function show(Laporan $laporan): View
    {
        return view('laporan.show', compact('laporan'));
    }
     
/**
     * Show the form for editing the specified resource.
     */
    public function edit(Laporan $laporan): View
    {
        return view('laporan.edit', compact('laporan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LaporanUpdateRequest $request, Laporan $laporan): RedirectResponse
    {

        // Validasi data
        $input = $request->validated();

        // Ambil user berdasarkan user_user_id yang diinputkan
        $user = User::find($request->input('user_user_id'));

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        // Dapatkan camp_id dari user yang bersangkutan
        $camp = $user->camp;

        // Periksa apakah camp ada
        if (!$camp) {
            return redirect()->back()->with('error', 'Camp not found for this user');
        }

        // Dapatkan bencana_id dari camp yang terkait
        $bencana = $camp->bencana;

        // Periksa apakah bencana ada
        if (!$bencana) {
            return redirect()->back()->with('error', 'Bencana not found for this camp');
        }

        // Tambahkan camp_id dan bencana_id ke data yang akan disimpan
        $input['camp_camp_id'] = $camp->id_camp;
        $input['bencana_id_bencana'] = $bencana->id_bencana;

        // Upload gambar baru jika ada
        if ($request->file('gambar_laporan')) {
            // Hapus gambar lama
            if ($laporan->gambar_laporan) {
                Storage::delete($laporan->gambar_laporan);
            }
            $path = $request->file('gambar_laporan')->store('laporan', 'public');
            $laporan->gambar_laporan = $path; // Simpan path gambar baru
        }

        // Perbarui record Laporan dengan data yang tervalidasi dan mungkin path gambar baru
        $laporan->update($input);

        // Redirect dengan pesan sukses
        return redirect()->route('laporan.index')
            ->with('success', 'Laporan updated successfully.');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laporan $laporan): RedirectResponse
    {
        $laporan->delete();

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan deleted successfully.');
    }

    public function showp(Laporan $laporan): View
    {
        return view('laporan-p.show', compact('laporan'));
    }

    public function createp(): View
    {
        return view('laporan-p.create');
    }

    public function indexp(Request $request): View
    {
        $search = $request->input('search');
        
        // Modify the query to handle search
        $laporans = Laporan::where('judul', 'LIKE', "%{$search}%")->paginate(10);
        
        return view('laporan-p.index', compact('laporans', 'search'))
            ->with('i', (request()->input('page', 1) - 1) * 10);
    }
}

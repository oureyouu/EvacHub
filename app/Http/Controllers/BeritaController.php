<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\BeritaStoreRequest;
use App\Http\Requests\BeritaUpdateRequest;

class BeritaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $berita = Berita::all();
        return view('berita.index', compact('berita'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('berita.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'judul_berita' => 'required|string',
            'konten_lengkap' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Cek apakah ada file gambar yang di-upload
        if ($request->hasFile('gambar')) {
            // Simpan gambar di folder 'public/berita' dan dapatkan path-nya
            $file = $request->file('gambar')->store('berita', 'public');
        } else {
            $file = null; // Atau bisa berikan nilai default jika diperlukan
        }

        // Buat slug untuk link
        $slug = Str::slug($request->input('judul_berita'));

        // Simpan berita
        Berita::create([
            'judul_berita' => $request->input('judul_berita'),
            'gambar' => $file, // Pastikan $file berisi path gambar
            'konten_lengkap' => $request->input('konten_lengkap'),
            'link' => $slug,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $berita = Berita::where('link', $slug)->firstOrFail();
        return view('berita.show', compact('berita'));
    }

    // Pencarian berdasarkan judul berita
    public function search(Request $request)
    {
        $query = $request->get('query');
        $method = $request->get('method');

        $results = Berita::where('judul_berita', 'LIKE', "%{$query}%")->get();

        return response()->json($results);
    }


    /**
     * Show the form for editing the specified resource.
     */
     // Menampilkan form edit berita
    public function edit($slug)
    {
        $berita = Berita::where('link', $slug)->firstOrFail(); // Menggunakan slug untuk mencari berita
        return view('berita.edit', compact('berita'));
    }

    // Update berita
    public function update(BeritaUpdateRequest $request, $slug)
    {
        // Mengambil berita berdasarkan slug
        $berita = Berita::where('link', $slug)->firstOrFail();

        // Validasi input
        $request->validate([
            'judul_berita' => 'required|max:255',
            'konten_lengkap' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Upload gambar baru jika ada
        if ($request->file('gambar')) {
            // Hapus gambar lama
            if ($berita->gambar) {
                Storage::delete($berita->gambar);
            }
            $path = $request->file('gambar')->store('berita', 'public');
            $berita->gambar = $path; // Simpan path gambar baru
        }

        // Update slug jika judul berubah
        $slug = Str::slug($request->input('judul_berita'));

        // Update data berita
        $berita->update([
            'judul_berita' => $request->input('judul_berita'),
            'konten_lengkap' => $request->input('konten_lengkap'),
            'link' => $slug,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slug)
    {
        // Cari berita berdasarkan slug (link)
        $berita = Berita::where('link', $slug)->first();
        
        // Jika berita tidak ditemukan, kembalikan ke halaman index dengan pesan error
        if (!$berita) {
            return redirect()->route('berita.index')->with('error', 'Berita tidak ditemukan.');
        }

        // Jika berita memiliki gambar, hapus dari storage
        if ($berita->gambar) {
            Storage::delete($berita->gambar);
        }

        // Hapus berita dari database
        $berita->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    // Menampilkan halaman index di gen
    public function indexa()
    {
        // Ambil semua berita atau data lain yang dibutuhkan
        $berita = Berita::all(); // Ganti dengan logika pengambilan data yang sesuai
        return view('berita-m.index', compact('berita'));
    }

    public function showa($slug)
    {
        $berita = Berita::where('link', $slug)->firstOrFail();
        return view('berita-m.show', compact('berita'));
    }

    // Menampilkan detail berita berdasarkan slug

}
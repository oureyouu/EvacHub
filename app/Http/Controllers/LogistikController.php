<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log; 
use App\Models\LogistikPusat;
use App\Models\MasterLogistik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use App\Models\TransaksiLogistik;
use App\Models\DetailTransaksi;
use App\Models\Camp; 
use App\Models\StokLogistikCamp;


class LogistikController extends Controller
{
    // Menampilkan form tambah logistik baru
    public function create()
    {
        // Mengambil semua data dari master_logistik
        $masterLogistik = MasterLogistik::all();
        
        // Kirim data ke view addlogistik.blade.php
        return view('addlogistik', compact('masterLogistik'));
    }

    public function store(Request $request)
    {
        // Pertama-tama cek apakah barang yang ingin ditambahkan adalah barang baru atau barang yang sudah ada
        $isNew = $request->masterlogistik_id_barang === 'new';

        // Validasi input dari form
        $request->validate([
            'masterlogistik_id_barang' => $isNew ? 'nullable|string' : 'required|exists:master_logistik,id_barang',
            'new_nama_barang' => $isNew ? 'required|string' : 'nullable',
            'new_satuan_barang' => $isNew ? 'required|string' : 'nullable',
            'new_kategori_barang' => $isNew ? 'required|string' : 'nullable',
            'stok_barang_pusat' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
            'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:tanggal_masuk'
        ]);

        try {
            if ($isNew) {
                // Cek apakah barang baru sudah ada di master_logistik berdasarkan nama_barang
                $existingBarang = MasterLogistik::where('nama_barang', $request->new_nama_barang)->first();
                
                if ($existingBarang) {
                    // Jika barang sudah ada, ambil ID barang yang sudah ada
                    $barangId = $existingBarang->id_barang;
                } else {
                    try {
                        // Jika barang belum ada, buat barang baru di master_logistik
                        $newBarang = MasterLogistik::create([
                            'nama_barang' => $request->new_nama_barang,
                            'satuan_barang' => $request->new_satuan_barang,
                            'kategori_barang' => $request->new_kategori_barang,
                        ]);
                        
                        // Ambil ID dari barang yang baru saja dibuat
                        $barangId = $newBarang->id_barang;
                    } catch (\Exception $e) {
                        return back()->with('error', 'Gagal menambahkan barang baru: ' . $e->getMessage());
                    }
                }
            } else {
                // Jika menggunakan barang yang sudah ada, ambil ID dari dropdown
                $barangId = $request->masterlogistik_id_barang;
            }

            try {
                // Simpan data logistik ke tabel logistik_pusat
                LogistikPusat::create([
                    'masterlogistik_id_barang' => $barangId,
                    'stok_barang_pusat' => $request->stok_barang_pusat,
                    'tanggal_masuk' => $request->tanggal_masuk,
                    'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa
                ]);

                // Redirect ke halaman daftar logistik dengan pesan sukses
                return redirect()->route('logistik.index')->with('success', 'Logistik berhasil ditambahkan');
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal menyimpan data logistik: ' . $e->getMessage());
            }

        } catch (\Exception $e) {
            // Tangani jika terjadi error yang tidak terduga
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }



    // Menampilkan daftar logistik
    public function index()
    {
        // Ambil semua data logistik dengan relasi ke master_logistik
        $logistik = LogistikPusat::with('masterLogistik')->get();
        
        // Kirim data ke view daftarlogistik.blade.php
        return view('daftarlogistik', compact('logistik'));
    }


    // Update kuantitas logistik
    public function updateQuantity(Request $request, $id)
    {
        // Validasi input kuantitas
        $request->validate([
            'stok_barang_pusat' => 'required|integer|min:1',
        ]);

        try {
            // Cari data logistik berdasarkan id dan update kuantitasnya
            $logistik = LogistikPusat::findOrFail($id);
            $logistik->update([
                'stok_barang_pusat' => $request->stok_barang_pusat,
            ]);

            return response()->json(['message' => 'Kuantitas berhasil diperbarui'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui kuantitas: ' . $e->getMessage()], 500);
        }
    }


    // Hapus logistik
    public function destroy($id)
    {
        try {
            // Hapus data logistik berdasarkan id
            $logistik = LogistikPusat::findOrFail($id);
            $logistik->delete();

            return redirect()->route('logistik.index')->with('success', 'Logistik berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus logistik: ' . $e->getMessage());
        }
    }

    public function createDistribusi()
    {
        // Ambil semua data logistik dan camp dari database
        $logistik = MasterLogistik::all();
        $camps = Camp::all();  // Mengambil semua data camp

        // Kirim data logistik dan camp ke view
        return view('formdistribusi', compact('logistik', 'camps'));
    }



    public function storeDistribusi(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'camp_id_camp' => 'required|integer',
            'status_transaksi' => 'required|string',
            'barang' => 'required|array',
            'barang.*.id_barang' => 'required|exists:master_logistik,id_barang',
            'barang.*.kuantitas_distribusi' => 'required|integer|min:1',
        ]);

        // Simpan data transaksi logistik
        $transaksi = TransaksiLogistik::create([
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'camp_id_camp' => $request->camp_id_camp,
            'status_transaksi' => $request->status_transaksi,
        ]);

        // Simpan detail barang yang didistribusikan
        foreach ($request->barang as $barang) {
            DetailTransaksi::create([
                'transaksilogistik_id_transaksi' => $transaksi->id_transaksi,
                'masterlogistik_id_barang' => $barang['id_barang'],
                'kuantitas_distribusi' => $barang['kuantitas_distribusi'],
            ]);

            // Kurangi stok barang di logistik pusat
            $logistik = LogistikPusat::where('masterlogistik_id_barang', $barang['id_barang'])->first();
            $logistik->update([
                'stok_barang_pusat' => $logistik->stok_barang_pusat - $barang['kuantitas_distribusi']
            ]);
        }

        // Redirect ke daftar distribusi
        return redirect()->route('distribusi.index')->with('success', 'Distribusi berhasil ditambahkan');
    }

    // Menampilkan daftar distribusi
    public function indexDistribusi()
    {
        // Mengambil semua transaksi dengan relasi ke camp
        $transaksi = TransaksiLogistik::with('camp')->get();
        
        // Kirim data ke view daftar distribusi
        return view('daftardistribusi', compact('transaksi'));
    }

    // Menampilkan detail transaksi distribusi
    public function showDetailDistribusi($id)
    {
        $transaksi = TransaksiLogistik::with('detailTransaksi.masterLogistik')->findOrFail($id);
        
        return view('detailtransaksi', compact('transaksi'));
    }
   
    public function updateStatusDistribusi(Request $request, $id)
    {
        $request->validate([
            'status_transaksi' => 'required|string|in:dikirim,selesai',
        ]);

        DB::beginTransaction(); // Memulai transaksi

        try {
            // Cari data transaksi berdasarkan ID
            $transaksi = TransaksiLogistik::findOrFail($id);

            // Update status transaksi
            $transaksi->update([
                'status_transaksi' => $request->status_transaksi,
            ]);

            // Setelah status berhasil diubah menjadi "Selesai", jalankan function insert stok
            if ($request->status_transaksi === 'selesai') {
                $this->insertToStokLogistikCamp($transaksi);  // Panggil fungsi insert stok
            }

            DB::commit(); // Commit transaksi jika semua berhasil
            return response()->json(['message' => 'Status berhasil diperbarui'], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan semua perubahan jika ada kesalahan
            return response()->json(['message' => 'Gagal memperbarui status: ' . $e->getMessage()], 500);
        }
    }

    public function insertToStokLogistikCamp($transaksi)
    {
        if ($transaksi->status_transaksi === 'selesai') {
            foreach ($transaksi->detailTransaksi as $detail) {
                // Validasi apakah ID barang ada di tabel logistik_pusat
                $logistikPusat = LogistikPusat::find($detail->masterlogistik_id_barang);
                if (!$logistikPusat) {
                    throw new \Exception('ID barang ' . $detail->masterlogistik_id_barang . ' tidak ditemukan di tabel logistik_pusat');
                }

                // Cek apakah stok barang di camp sudah ada berdasarkan 'camp_id_camp' dan 'logistikpusat_id_stok_pusat'
                $stokCamp = DB::table('stok_logistik_camp')
                    ->where('camp_id_camp', $transaksi->camp_id_camp)
                    ->where('logistikpusat_id_stok_pusat', $detail->masterlogistik_id_barang)
                    ->first();

                if ($stokCamp) {
                    // Jika stok sudah ada, tambahkan kuantitas
                    DB::table('stok_logistik_camp')
                        ->where('camp_id_camp', $transaksi->camp_id_camp)
                        ->where('logistikpusat_id_stok_pusat', $detail->masterlogistik_id_barang)
                        ->update([
                            'sisa_stok_camp' => $stokCamp->sisa_stok_camp + $detail->kuantitas_distribusi
                        ]);
                } else {
                    // Jika stok belum ada, buat entri baru
                    DB::table('stok_logistik_camp')->insert([
                        'camp_id_camp' => $transaksi->camp_id_camp,
                        'logistikpusat_id_stok_pusat' => $detail->masterlogistik_id_barang,
                        'sisa_stok_camp' => $detail->kuantitas_distribusi,
                    ]);
                }
            }
        }
    }


    public function stokPerCamp()
    {
        // Ambil data stok logistik dengan relasi camp dan logistik pusat
        $stokPerCamp = StokLogistikCamp::with(['camp', 'logistikPusat.masterLogistik'])->get();

        return view('stokpercamp', compact('stokPerCamp'));
    }


    public function destroyDistribusi($id)
    {
        DB::beginTransaction(); // Memulai transaksi

        try {
            // Cari transaksi logistik berdasarkan ID
            $transaksi = TransaksiLogistik::findOrFail($id);

            // Simpan detail transaksi sebelum dihapus, untuk mengembalikan stok nanti
            $detailTransaksi = $transaksi->detailTransaksi;

            // Hapus detail transaksi terlebih dahulu
            $transaksi->detailTransaksi()->delete();

            // Hapus transaksi logistik
            $transaksi->delete();

            // Setelah transaksi dan detailnya dihapus, kembalikan stok ke logistik pusat
            foreach ($detailTransaksi as $detail) {
                // Cari stok logistik pusat berdasarkan ID barang
                $logistikPusat = LogistikPusat::where('masterlogistik_id_barang', $detail->masterlogistik_id_barang)->first();
                
                if ($logistikPusat) {
                    // Tambahkan kembali kuantitas yang didistribusikan ke stok pusat
                    $logistikPusat->update([
                        'stok_barang_pusat' => $logistikPusat->stok_barang_pusat + $detail->kuantitas_distribusi
                    ]);
                } else {
                    // Jika tidak ditemukan, lemparkan error
                    throw new \Exception('Stok logistik pusat tidak ditemukan untuk barang ID: ' . $detail->masterlogistik_id_barang);
                }
            }

            DB::commit(); // Commit transaksi jika semua berhasil

            // Redirect ke daftar distribusi dengan pesan sukses
            return redirect()->route('distribusi.index')->with('success', 'Distribusi berhasil dihapus dan stok pusat telah diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback jika ada error

            // Kembalikan pesan error
            return redirect()->route('distribusi.index')->with('error', 'Gagal menghapus distribusi: ' . $e->getMessage());
        }
    }
    
    public function destroyStokPerCamp($camp_id_camp, $logistikpusat_id_stok_pusat)
    {
        try {
            // Hapus data stok_logistik_camp berdasarkan camp_id_camp dan logistikpusat_id_stok_pusat
            DB::table('stok_logistik_camp')
                ->where('camp_id_camp', $camp_id_camp)
                ->where('logistikpusat_id_stok_pusat', $logistikpusat_id_stok_pusat)
                ->delete();

            // Redirect ke stokpercamp.index setelah penghapusan berhasil
            return redirect()->route('stokpercamp.index')->with('success', 'Stok per camp berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus stok: ' . $e->getMessage());
        }
    }

    public function updateStokPerCamp(Request $request, $camp_id_camp, $logistikpusat_id_stok_pusat)
    {
        $request->validate([
            'sisa_stok_camp' => 'required|integer|min:1'
        ]);

        // Update stok berdasarkan camp_id_camp dan logistikpusat_id_stok_pusat
        DB::table('stok_logistik_camp')
            ->where('camp_id_camp', $camp_id_camp)
            ->where('logistikpusat_id_stok_pusat', $logistikpusat_id_stok_pusat)
            ->update(['sisa_stok_camp' => $request->sisa_stok_camp]);

        return response()->json(['message' => 'Stok berhasil diperbarui']);
    }



}
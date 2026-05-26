<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Distribusi Logistik</title>
    @vite(['resources/css/manajemenlogistik.css', 'resources/js/app.js'])
</head>

<body class="form-distribusi-page">

@include('navbar-petugas')

<div class="form-container">
    <h2 style="text-align: center; margin-bottom: 20px;">Form Pendistribusian Logistik</h2>
    <form id="distribusiForm" method="POST" action="{{ route('transaksi.store') }}">
        @csrf

        <!-- Tanggal Distribusi -->
        <div style="margin-bottom: 15px;">
            <label for="tanggal_distribusi">Tanggal Distribusi</label>
            <input type="date" id="tanggal_distribusi" name="tanggal_transaksi" required style="width: 100%; padding: 10px; box-sizing: border-box;">
        </div>

        <!-- Camp Tujuan -->
        <div style="margin-bottom: 15px;">
            <label for="camp_tujuan">Camp Tujuan</label>
            <select id="camp_tujuan" name="camp_id_camp" required style="width: 100%; padding: 10px; box-sizing: border-box;">
                <option value="" disabled selected>Pilih Camp Tujuan</option>
                @foreach ($camps as $camp)
                    <option value="{{ $camp->id_camp }}">{{ $camp->nama_camp }}</option>
                @endforeach
            </select>
        </div>

        <!-- Dynamic Barang -->
        <div id="barangContainer" style="margin-bottom: 15px;">
            <div class="barang-item" style="display: flex; justify-content: space-between; gap: 10px;">
                <div style="width: 48%;">
                    <label for="barang_1">Nama Barang</label>
                    <select name="barang[0][id_barang]" required style="width: 100%; padding: 10px; box-sizing: border-box;">
                        @foreach ($logistik as $item)
                            <option value="{{ $item->id_barang }}">{{ $item->nama_barang }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="width: 48%;">
                    <label for="kuantitas_1">Kuantitas</label>
                    <input type="number" name="barang[0][kuantitas_distribusi]" min="1" required style="width: 100%; padding: 10px; box-sizing: border-box;">
                </div>
            </div>
        </div>

        <!-- Tombol Tambah Barang -->
        <div style="margin-bottom: 15px;">
            <button type="button" id="tambahBarangBtn" style="width: 100%; padding: 10px; background-color: #d32f2f; color: white; border: none; cursor: pointer;">Tambah Barang</button>
        </div>

        <!-- Status Pengiriman -->
        <div style="margin-bottom: 15px;">
            <label for="status_pengiriman">Status Pengiriman</label>
            <select id="status_pengiriman" name="status_transaksi" required style="width: 100%; padding: 10px; box-sizing: border-box;">
                <option value="dikirim">dikirim</option>
                <option value="selesai">selesai</option>
            </select>
        </div>

        <!-- Tombol Submit ditempatkan di akhir container -->
        <div style="margin-top: 30px; text-align: center;">
            <button type="submit" class="submit-btn" style="padding: 10px 20px; background-color: #d32f2f; color: white; border: none; cursor: pointer;">Submit Form</button>
        </div>

    </form>
</div>

<script>
    let barangCounter = 1;

    document.getElementById('tambahBarangBtn').addEventListener('click', function() {
        const barangContainer = document.getElementById('barangContainer');
        const newBarang = document.createElement('div');
        newBarang.classList.add('barang-item');
        newBarang.style.display = "flex";
        newBarang.style.justifyContent = "space-between";
        newBarang.style.gap = "10px";
        newBarang.style.marginBottom = "15px";
        newBarang.innerHTML = `
            <div style="width: 48%;">
                <label for="barang_${barangCounter}">Nama Barang</label>
                <select name="barang[${barangCounter}][id_barang]" required style="width: 100%; padding: 10px; box-sizing: border-box;">
                    @foreach ($logistik as $item)
                        <option value="{{ $item->id_barang }}">{{ $item->nama_barang }}</option>
                    @endforeach
                </select>
            </div>
            <div style="width: 48%;">
                <label for="kuantitas_${barangCounter}">Kuantitas</label>
                <input type="number" name="barang[${barangCounter}][kuantitas_distribusi]" min="1" required style="width: 100%; padding: 10px; box-sizing: border-box;">
            </div>
        `;
        barangContainer.appendChild(newBarang);
        barangCounter++;
    });
</script>

</body>
</html>

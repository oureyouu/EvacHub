<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Logistik</title>
    @vite(['resources/css/manajemenlogistik.css', 'resources/js/app.js'])
</head>

<body class="add-logistik-page">
    @include('navbar-petugas')

    <div class="form-container">
        <h2>Tambah Logistik</h2>

        <!-- Pesan Error -->
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Pesan Validasi Error -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('logistik.store') }}" method="POST">
            @csrf

            <!-- Nama Barang -->
            <div class="form-group">
                <label for="masterlogistik_id_barang">Nama Barang</label>
                <select id="masterlogistik_id_barang" name="masterlogistik_id_barang" required onchange="toggleNewBarangInputs(this)">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($masterLogistik as $barang)
                        <option value="{{ $barang->id_barang }}" {{ old('masterlogistik_id_barang') == $barang->id_barang ? 'selected' : '' }}>
                            {{ $barang->nama_barang }} ({{ $barang->satuan_barang }})
                        </option>
                    @endforeach
                    <option value="new" {{ old('masterlogistik_id_barang') == 'new' ? 'selected' : '' }}>+ Barang Baru</option>
                </select>
            </div>

            <!-- Input Barang Baru -->
            <div id="newBarangInputs" style="{{ old('masterlogistik_id_barang') === 'new' ? '' : 'display: none;' }}">
                <div class="form-group">
                    <label for="new_nama_barang">Nama Barang Baru</label>
                    <input type="text" id="new_nama_barang" name="new_nama_barang" value="{{ old('new_nama_barang') }}">
                </div>

                <div class="form-group">
                    <label for="new_satuan_barang">Satuan Barang Baru</label>
                    <input type="text" id="new_satuan_barang" name="new_satuan_barang" value="{{ old('new_satuan_barang') }}">
                </div>

                <div class="form-group">
                    <label for="new_kategori_barang">Kategori Barang Baru</label>
                    <select id="new_kategori_barang" name="new_kategori_barang">
                        <option value="pangan" {{ old('new_kategori_barang') == 'pangan' ? 'selected' : '' }}>Pangan</option>
                        <option value="sandang" {{ old('new_kategori_barang') == 'sandang' ? 'selected' : '' }}>Sandang</option>
                        <option value="lainnya" {{ old('new_kategori_barang') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
            </div>

            <!-- Kuantitas -->
            <div class="form-group">
                <label for="stok_barang_pusat">Kuantitas</label>
                <input type="number" id="stok_barang_pusat" name="stok_barang_pusat" value="{{ old('stok_barang_pusat') }}" required>
            </div>

            <!-- Tanggal Masuk -->
            <div class="form-group">
                <label for="tanggal_masuk">Tanggal Masuk (yyyy-mm-dd)</label>
                <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" required>
            </div>

            <!-- Tanggal Kadaluarsa -->
            <div class="form-group">
                <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa (yyyy-mm-dd)</label>
                <input type="date" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}">
            </div>

            <!-- Tombol Submit -->
            <div class="form-group">
                <button type="submit" class="submit-btn">Tambah Logistik</button>
            </div>
        </form>
    </div>

    <script>
        function toggleNewBarangInputs(selectElement) {
            var newBarangInputs = document.getElementById('newBarangInputs');
            if (selectElement.value === 'new') {
                newBarangInputs.style.display = 'block';
            } else {
                newBarangInputs.style.display = 'none';
            }
        }
    </script>
</body>

</html>

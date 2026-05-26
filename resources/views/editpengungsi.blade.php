<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengungsi</title>
    @vite(['resources/css/manajemenpengungsi.css', 'resources/js/app.js'])
</head>
<body class="add-pengungsi-page"> <!-- Gunakan class yang sama dengan form tambah -->
@include('navbar-petugas')

<div class="form-container">
    <h2>Edit Pengungsi</h2>

    <!-- Menampilkan Pesan Error -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Menampilkan Pesan Sukses -->
    @if (session('success'))
        <div class="alert alert-success" style="margin-bottom: 20px; padding: 10px; background-color: #d4edda; color: #155724;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pengungsi.update', $pengungsi->id_pengungsi) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nama_pengungsi">Nama Lengkap</label>
        <input type="text" id="nama_pengungsi" name="nama_pengungsi" value="{{ old('nama_pengungsi', $pengungsi->nama_pengungsi) }}" required>

        <label for="jenis_kelamin_pengungsi">Jenis Kelamin</label>
        <select id="jenis_kelamin_pengungsi" name="jenis_kelamin_pengungsi" required>
            <option value="LAKI LAKI" {{ old('jenis_kelamin_pengungsi', $pengungsi->jenis_kelamin_pengungsi) == 'LAKI LAKI' ? 'selected' : '' }}>Laki-laki</option>
            <option value="PEREMPUAN" {{ old('jenis_kelamin_pengungsi', $pengungsi->jenis_kelamin_pengungsi) == 'PEREMPUAN' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <label for="nik_pengungsi">NIK</label>
        <input type="text" id="nik_pengungsi" name="nik_pengungsi" value="{{ old('nik_pengungsi', $pengungsi->nik_pengungsi) }}" required>

        <label for="usia_pengungsi">Usia</label>
        <input type="number" id="usia_pengungsi" name="usia_pengungsi" value="{{ old('usia_pengungsi', $pengungsi->usia_pengungsi) }}" required>

        <label for="alamat_pengungsi">Alamat</label>
        <input type="text" id="alamat_pengungsi" name="alamat_pengungsi" value="{{ old('alamat_pengungsi', $pengungsi->alamat_pengungsi) }}" required>

        <label for="kondisi_kesehatan_pengungsi">Kondisi Kesehatan</label>
        <select id="kondisi_kesehatan_pengungsi" name="kondisi_kesehatan_pengungsi" required>
            <option value="sehat" {{ old('kondisi_kesehatan_pengungsi', $pengungsi->kondisi_kesehatan_pengungsi) == 'sehat' ? 'selected' : '' }}>Sehat</option>
            <option value="sakit ringan" {{ old('kondisi_kesehatan_pengungsi', $pengungsi->kondisi_kesehatan_pengungsi) == 'sakit ringan' ? 'selected' : '' }}>Sakit Ringan</option>
            <option value="sakit berat" {{ old('kondisi_kesehatan_pengungsi', $pengungsi->kondisi_kesehatan_pengungsi) == 'sakit berat' ? 'selected' : '' }}>Sakit Berat</option>
        </select>

        <label for="camp_id_camp">Ditempatkan di</label>
        <select id="camp_id_camp" name="camp_id_camp" required>
            @foreach($camps as $camp)
                <option value="{{ $camp->id_camp }}" {{ old('camp_id_camp', $pengungsi->camp_id_camp) == $camp->id_camp ? 'selected' : '' }}>{{ $camp->nama_camp }}</option>
            @endforeach
        </select>

        <label for="tanggal_mengungsi">Tanggal Mengungsi</label>
        <input type="date" id="tanggal_mengungsi" name="tanggal_mengungsi" value="{{ old('tanggal_mengungsi', $pengungsi->tanggal_mengungsi) }}" required>

        <label for="bencana_id_bencana">Nama Bencana</label>
        <select id="bencana_id_bencana" name="bencana_id_bencana" required>
            @foreach($bencanaList as $bencana)
                <option value="{{ $bencana->id_bencana }}" {{ old('bencana_id_bencana', $pengungsi->bencana_id_bencana) == $bencana->id_bencana ? 'selected' : '' }}>{{ $bencana->nama_bencana }}</option>
            @endforeach
        </select>

        <button type="submit" class="submit-btn">Perbarui Pengungsi</button>
    </form>
</div>

<!-- Script untuk update daftar camp berdasarkan bencana -->
<script>
    document.getElementById('bencana_id_bencana').addEventListener('change', function () {
        var bencanaId = this.value;

        // Lakukan AJAX request untuk mendapatkan daftar camp berdasarkan bencana
        fetch(`/camps/${bencanaId}`)
            .then(response => response.json())
            .then(data => {
                var campSelect = document.getElementById('camp_id_camp');
                campSelect.innerHTML = ''; // Kosongkan opsi camp sebelumnya
                
                // Tambahkan opsi camp baru berdasarkan data yang diterima
                data.forEach(function(camp) {
                    var option = document.createElement('option');
                    option.value = camp.id_camp;
                    option.text = camp.nama_camp;
                    campSelect.appendChild(option);
                });
            });
    });
</script>

</body>
</html>

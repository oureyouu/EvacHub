<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengungsi</title>
    @vite(['resources/css/manajemenpengungsi.css', 'resources/js/app.js'])
</head>

<body class="add-pengungsi-page">
@include('navbar-petugas')

    <!-- FORM ADD PENGUNGSI -->
    <div class="form-container">
        <h2>Tambah Pengungsi</h2>
        <!-- resources/views/add_pengungsi.blade.php -->
        <form id="addPengungsiForm" action="{{ route('pengungsi.store') }}" method="POST">
            @csrf
            <label for="nama_pengungsi">Nama Lengkap</label>
            <input type="text" id="nama_pengungsi" name="nama_pengungsi" required>

            <label for="jenis_kelamin_pengungsi">Jenis Kelamin</label>
            <select id="jenis_kelamin_pengungsi" name="jenis_kelamin_pengungsi" required>
                <option value="LAKI LAKI">Laki-laki</option>
                <option value="PEREMPUAN">Perempuan</option>
            </select>

            <label for="nik_pengungsi">NIK</label>
            <input type="text" id="nik_pengungsi" name="nik_pengungsi" required>

            <label for="usia_pengungsi">Usia</label>
            <input type="number" id="usia_pengungsi" name="usia_pengungsi" required>

            <label for="alamat_pengungsi">Alamat</label>
            <input type="text" id="alamat_pengungsi" name="alamat_pengungsi" required>

            <label for="kondisi_kesehatan_pengungsi">Kondisi Kesehatan</label>
            <select id="kondisi_kesehatan_pengungsi" name="kondisi_kesehatan_pengungsi" required>
                <option value="sehat">Sehat</option>
                <option value="sakit ringan">Sakit Ringan</option>
                <option value="sakit berat">Sakit Berat</option>
            </select>

            <label for="nama_camp">Ditempatkan di</label>
            <select id="camp_id_camp" name="camp_id_camp" required>
                @foreach($camps as $camp)
                    <option value="{{ $camp->id_camp }}">{{ $camp->nama_camp }}</option>
                @endforeach
            </select>
            

            <label for="tanggal_mengungsi">Tanggal Mengungsi</label>
            <input type="date" id="tanggal_mengungsi" name="tanggal_mengungsi" required>

            <label for="nama_bencana">Nama Bencana</label>
            <select id="bencana_id_bencana" name="bencana_id_bencana" required>
                @foreach($bencanaList as $bencana)
                    <option value="{{ $bencana->id_bencana }}">{{ $bencana->nama_bencana }}</option>
                @endforeach
            </select>

            <button type="submit" class="submit-btn">Tambah Pengungsi</button>
        </form>

    </div>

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

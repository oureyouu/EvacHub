<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Pengungsi</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/manajemenpengungsi.css', 'resources/js/app.js'])
</head>

<body>
@include('navbar-petugas')

<main>
    <section class="biodata-section">
        <h1>Biodata Pengungsi</h1>

        <div id="biodata-container">
            <p><strong>Nama:</strong> {{ $pengungsi->nama_pengungsi }}</p>
            <p><strong>Umur:</strong> {{ $pengungsi->usia_pengungsi }}</p>
            <p><strong>Jenis Kelamin:</strong> {{ $pengungsi->jenis_kelamin_pengungsi }}</p>
            <p><strong>NIK:</strong> {{ $pengungsi->nik_pengungsi }}</p>
            <p><strong>Nomor Telepon:</strong> -</p> <!-- Sesuaikan jika ada kolom telepon -->
            <p><strong>Tempat Pengungsian:</strong> {{ $pengungsi->camp->nama_camp ?? 'Tidak diketahui' }}</p>
            <p><strong>Desa:</strong> {{ $pengungsi->alamat_pengungsi }}</p>
            <p><strong>Kondisi:</strong> {{ $pengungsi->kondisi_kesehatan_pengungsi }}</p>
            <p><strong>Tanggal Masuk:</strong> {{ $pengungsi->tanggal_mengungsi }}</p>
            <p><strong>Status:</strong> Aktif</p> <!-- Anda dapat mengubah ini sesuai dengan logika bisnis Anda -->
        </div>

        <a class="back-link" href="{{ route('pengungsi.index') }}">Kembali ke Daftar Pengungsi</a>
    </section>
</main>

<script>
</script>
</body>
</html>

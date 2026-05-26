<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi Distribusi</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/manajemenpengungsi.css', 'resources/js/app.js']) <!-- Ganti CSS sesuai halaman biodata -->
</head>

<body>
    @include('navbar-petugas')

    <main>
        <section class="biodata-section"> <!-- Gunakan kelas yang sama dengan halaman biodata -->
            <h1>Detail Transaksi Distribusi</h1>

            <div id="biodata-container"> <!-- Gunakan struktur yang sama dengan biodata -->
                @foreach($transaksi->detailTransaksi as $detail)
                    <p><strong>Nama Barang:</strong> {{ $detail->masterLogistik->nama_barang }}</p>
                    <p><strong>Kuantitas Distribusi:</strong> {{ $detail->kuantitas_distribusi }}</p>
                @endforeach
            </div>

            <a class="back-link" href="{{ route('distribusi.index') }}">Kembali ke Daftar Distribusi</a>
        </section>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            // Jika masih ingin menggunakan DataTables untuk tabel
            $('#detailTransaksiTable').DataTable({
                paging: true,
                searching: false,
                dom: 'frtip',
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
            });
        });
    </script>
</body>
</html>

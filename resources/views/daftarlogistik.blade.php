<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Logistik</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/manajemenlogistik.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
</head>

<body>
    @include('navbar-petugas')

    <!-- TABEL DAFTAR LOGISTIK -->
    <main class="logistik-page">
        <section class="table-container">
            <h2>Daftar Logistik</h2>

            <!-- Pesan sukses -->
            @if (session('success'))
                <div style="color: green; margin-bottom: 15px; font-weight: bold;">
                    {{ session('success') }}
                </div>
            @endif

            <table id="logistikTable" class="logistik-list display">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Kategori Barang</th>
                        <th>Satuan Barang</th>
                        <th>Kuantitas</th>
                        <th>Tanggal Masuk</th>
                        <th>Tanggal Kadaluarsa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logistik as $item)
                    <tr data-id="{{ $item->id_stok_pusat }}">
                        <td>{{ $item->id_stok_pusat }}</td>
                        <td>{{ $item->masterLogistik->nama_barang }}</td>
                        <td>{{ $item->masterLogistik->kategori_barang }}</td>
                        <td>{{ $item->masterLogistik->satuan_barang }}</td>
                        <td>
                            <input type="number" class="kuantitas-input" value="{{ $item->stok_barang_pusat }}" min="1" data-id="{{ $item->id_stok_pusat }}" readonly style="border: none; outline: none; background-color: transparent; text-align: center; font-family: inherit; font-size: inherit; padding: 0;" />
                        </td>
                        <td>{{ $item->tanggal_masuk }}</td>
                        <td>{{ $item->tanggal_kadaluarsa ?? 'Tidak Ada' }}</td>
                        <td>
                            <!-- Tombol Edit -->
                            <button class="edit-btn btn-edit" data-id="{{ $item->id_stok_pusat }}"><i class='bx bx-edit'></i></button>
                            <!-- Tombol Simpan, disembunyikan awalnya -->
                            <button class="save-btn btn-save" data-id="{{ $item->id_stok_pusat }}" style="display: none;"><i class='bx bx-save'></i></button>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('logistik.destroy', $item->id_stok_pusat) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus logistik ini?');"><i class='bx bx-trash'></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables
            $('#logistikTable').DataTable({
                paging: true,
                searching: true,
                dom: 'frtip',
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
            });

            // Event untuk mengedit kuantitas
            $('.btn-edit').on('click', function() {
                let id = $(this).data('id');
                let row = $(this).closest('tr');
                row.find('.kuantitas-input').prop('readonly', false);
                $(this).hide(); // Sembunyikan tombol Edit
                row.find('.btn-save').show(); // Tampilkan tombol Simpan
            });

            // Event untuk menyimpan kuantitas yang telah diedit
            $('.btn-save').on('click', function() {
                let id = $(this).data('id');
                let row = $(this).closest('tr');
                let kuantitas = row.find('.kuantitas-input').val();

                $.ajax({
                    url: '/daftarlogistik/' + id + '/update-quantity',
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        stok_barang_pusat: kuantitas
                    },
                    success: function(response) {
                        alert('Kuantitas berhasil diperbarui');
                        row.find('.kuantitas-input').prop('readonly', true);
                        row.find('.btn-edit').show(); // Tampilkan tombol Edit lagi
                        row.find('.btn-save').hide(); // Sembunyikan tombol Simpan
                    },
                    error: function(xhr) {
                        alert('Terjadi kesalahan saat memperbarui kuantitas');
                    }
                });
            });
        });
    </script>
</body>

</html>

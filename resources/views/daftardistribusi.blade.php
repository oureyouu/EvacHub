<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Distribusi Logistik</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/manajemenlogistik.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
</head>

<body>
    @include('navbar-petugas')

    <main class="logistik-page">
        <section class="table-container">
            <h2>Daftar Distribusi Logistik</h2>

            <!-- Pesan sukses -->
            @if (session('success'))
                <div style="color: green; margin-bottom: 15px; font-weight: bold;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tabel daftar distribusi logistik -->
            <table id="distribusiTable" class="logistik-list display">
                <thead>
                    <tr>
                        <th width="10%">ID Transaksi</th>
                        <th width="20%">Tanggal</th>
                        <th width="25%">Camp Tujuan</th>
                        <th width="15%">Status</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi as $item)
                    <tr>
                        <td>{{ $item->id_transaksi }}</td>
                        <td>{{ $item->tanggal_transaksi }}</td>
                        <td>{{ $item->camp->nama_camp }}</td>
                        <td>
                            <!-- Dropdown untuk mengedit status -->
                            <select class="status-select" data-id="{{ $item->id_transaksi }}" disabled>
                                <option value="dikirim" {{ $item->status_transaksi == 'dikirim' ? 'selected' : '' }}>dikirim</option>
                                <option value="selesai" {{ $item->status_transaksi == 'selesai' ? 'selected' : '' }}>selesai</option>
                            </select>
                        </td>
                        <td>
                            <!-- Tombol Lihat Detail -->
                            <a href="{{ route('distribusi.detail', $item->id_transaksi) }}" class="btn-detail" title="Lihat Detail">
                                <i class='bx bx-show'></i>
                            </a>
                        
                            <!-- Tombol Edit -->
                            <button class="edit-btn btn-edit" data-id="{{ $item->id_transaksi }}" title="Edit Status">
                                <i class='bx bx-edit'></i>
                            </button>
                        
                            <!-- Tombol Simpan, disembunyikan awalnya -->
                            <button class="save-btn btn-save" data-id="{{ $item->id_transaksi }}" style="display: none;" title="Simpan Perubahan">
                                <i class='bx bx-save'></i>
                            </button>
                        
                            <!-- Tombol Hapus -->
                            <form action="{{ route('distribusi.destroy', $item->id_transaksi) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus distribusi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn btn-delete" title="Hapus Distribusi">
                                    <i class='bx bx-trash'></i>
                                </button>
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
            $('#distribusiTable').DataTable({
                paging: true,
                searching: true,
                dom: 'frtip',
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
            });
    
            // Event handler untuk tombol Edit
            $('.btn-edit').click(function() {
                var transaksiId = $(this).data('id');
                $(this).hide(); // Sembunyikan tombol edit
                $('.status-select[data-id="' + transaksiId + '"]').prop('disabled', false); // Aktifkan dropdown status
                $('.btn-save[data-id="' + transaksiId + '"]').show(); // Tampilkan tombol simpan
            });
    
            // Event handler untuk tombol Simpan
            $('.btn-save').click(function() {
                var transaksiId = $(this).data('id');
                var statusTransaksi = $('.status-select[data-id="' + transaksiId + '"]').val(); // Ambil nilai status yang dipilih
    
                // Kirim AJAX request untuk mengupdate status
                $.ajax({
                    url: '/daftarlogistik/' + transaksiId + '/update-status',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',  // Kirim CSRF token
                        status_transaksi: statusTransaksi  // Kirim status yang dipilih
                    },
                    success: function(response) {
                        alert('Status berhasil diperbarui!');
                        location.reload();  // Muat ulang halaman setelah update sukses
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);  // Tampilkan pesan error di console untuk debugging
                        alert('Gagal memperbarui status: ' + xhr.responseText);
                    }
                });
            });
        });
    </script>
    
</body>

</html>

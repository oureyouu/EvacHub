<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok per Camp</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/manajemenlogistik.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
</head>

<body>
    @include('navbar-petugas')

    <main class="camp-logistik-page">
        <section class="camp-table-container">
            <h2>Daftar Stok per Camp</h2>

            <!-- Pesan jika tidak ada data -->
            @if($stokPerCamp->isEmpty())
                <p style="color: red;">Tidak ada data stok untuk camp.</p>
            @else
                <!-- Loop untuk setiap camp -->
                @foreach($stokPerCamp->groupBy('camp_id_camp') as $campId => $items)
                    <h3>{{ optional($items->first()->camp)->nama_camp ?? 'Camp Tidak Ditemukan' }}</h3>
                    <table class="camp-logistik-list display">
                        <thead>
                            <tr>
                                <th>ID Camp</th>
                                <th>Nama Barang</th>
                                <th>Sisa Stok</th>
                                <th>Satuan</th>
                                <th>Aksi</th> <!-- Kolom Aksi -->
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->camp_id_camp }}</td>
                                <td>{{ optional($item->logistikPusat->masterLogistik)->nama_barang ?? 'Barang Tidak Ditemukan' }}</td>
                                <td>
                                    <!-- Nilai stok yang dapat diedit -->
                                    <span class="stok-value" data-id="{{ $item->camp_id_camp }}" style="color: black; width: 50px; display: inline-block; text-align: center;">{{ $item->sisa_stok_camp }}</span>
                                    <!-- Input stok yang akan muncul saat mengedit -->
                                    <input type="number" class="stok-input" value="{{ $item->sisa_stok_camp }}" min="1"
                                        data-camp-id="{{ $item->camp_id_camp }}" data-logistik-id="{{ $item->logistikpusat_id_stok_pusat }}"
                                        style="display: none; width: 50px; border: none; outline: none; background-color: transparent; text-align: center; font-family: inherit; font-size: inherit; padding: 0; margin: 0;" />
                                </td>                                                           
                                
                                <td>{{ optional($item->logistikPusat->masterLogistik)->satuan_barang ?? 'Satuan Tidak Ditemukan' }}</td>
                                <td>
                                    <!-- Tombol Edit -->
                                    <button class="edit-btn btn-edit" data-id="{{ $item->camp_id_camp }}" title="Edit Stok">
                                        <i class='bx bx-edit'></i>
                                    </button>

                                    <!-- Tombol Simpan, disembunyikan awalnya -->
                                    <button class="save-btn btn-save" data-id="{{ $item->camp_id_camp }}" style="display: none;" title="Simpan Perubahan">
                                        <i class='bx bx-save'></i>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('stokpercamp.destroy', ['camp_id_camp' => $item->camp_id_camp, 'logistikpusat_id_stok_pusat' => $item->logistikpusat_id_stok_pusat]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus stok ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn btn-delete" title="Hapus Stok">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </form>
                                    
                                    
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach
            @endif
        </section>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables
            $('.camp-logistik-list').DataTable();

            // Event handler untuk tombol Edit
            $('.btn-edit').click(function() {
                var row = $(this).closest('tr');
                row.find('.stok-value').hide(); // Sembunyikan nilai stok asli
                row.find('.stok-input').show(); // Tampilkan input untuk pengeditan
                row.find('.stok-input').prop('readonly', false); // Enable input
                $(this).hide(); // Sembunyikan tombol edit
                row.find('.save-btn').show(); // Tampilkan tombol simpan
            });

            // Event handler untuk tombol Simpan
            $('.btn-save').click(function() {
                var row = $(this).closest('tr');
                var campId = row.find('.stok-input').data('camp-id');
                var logistikId = row.find('.stok-input').data('logistik-id');
                var newStok = row.find('.stok-input').val();

                // AJAX untuk update stok menggunakan composite key
                $.ajax({
                    url: '/stokpercamp/' + campId + '/' + logistikId + '/update',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        sisa_stok_camp: newStok
                    },
                    success: function(response) {
                        alert('Stok berhasil diperbarui!');
                        row.find('.stok-value').text(newStok).show();  // Tampilkan nilai stok baru
                        row.find('.stok-input').hide();  // Sembunyikan input
                        row.find('.save-btn').hide();  // Sembunyikan tombol simpan
                        row.find('.btn-edit').show();  // Tampilkan tombol edit lagi
                        row.find('.stok-input').prop('readonly', true); // Disable input
                    },
                    error: function(xhr) {
                        alert('Gagal memperbarui stok: ' + xhr.responseText);
                    }
                });
            });
        });


    </script>
</body>

</html>

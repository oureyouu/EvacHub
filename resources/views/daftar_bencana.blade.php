<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Bencana</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/manajemenlogistik.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
</head>

<body>
    @include('navbar-admin')

    <!-- TABEL DAFTAR BENCANA -->
    <main class="logistik-page">
        <section class="table-container">
            <h2>Daftar Bencana</h2>

            <!-- Pesan sukses -->
            @if (session('success'))
                <div style="color: green; margin-bottom: 15px; font-weight: bold;">
                    {{ session('success') }}
                </div>
            @endif

            <table id="bencanaTable" class="logistik-list display">
                <thead>
                    <tr>
                        <th>Nama Bencana</th>
                        <th>Lokasi</th>
                        <th>Magnitudo</th>
                        <th>Kedalaman</th>
                        <th>Ketinggian</th>
                        <th>Status</th>
                        <th>Tanggal Terjadi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($bencana as $item)
                    <tr>
                        <td class="editable-nama_bencana">{{ $item->nama_bencana }}</td>
                        <td class="editable-lokasi">{{ $item->lokasi }}</td>
                        <td class="editable-magnitudo">{{ $item->magnitudo }}</td>
                        <td class="editable-kedalaman">{{ $item->kedalaman }}</td>
                        <td class="editable-ketinggian">{{ $item->ketinggian }}</td>
                        <td class="editable-status">{{ $item->status }}</td>
                        <td class="editable-tanggal_terjadi">{{ $item->tanggal_terjadi }}</td>
                        <td>
                            <a href="{{ route('bencana.edit', $item->id_bencana) }}" class="edit-btn">
                                <i class='bx bx-edit'></i>
                            </a>

                            <form action="{{ route('bencana.destroy', $item->id_bencana) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus bencana ini?');">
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
            $('#bencanaTable').DataTable({
                paging: true,
                searching: true,
                dom: 'frtip',
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
            });

            // Event untuk menyimpan bencana yang telah diedit
            $('.btn-save').on('click', function() {
                let id = $(this).data('id');
                let row = $(this).closest('tr');
                let dataToUpdate = {
                    _token: '{{ csrf_token() }}',
                    nama_bencana: row.find('.editable-nama_bencana').text(),
                    lokasi: row.find('.editable-lokasi').text(),
                    magnitudo: row.find('.editable-magnitudo').text(),
                    kedalaman: row.find('.editable-kedalaman').text(),
                    ketinggian: row.find('.editable-ketinggian').text(),
                    status: row.find('.editable-status').text(),
                    tanggal_terjadi: row.find('.editable-tanggal_terjadi').text(),
                };

                $.ajax({
                    url: '/bencana/' + id,
                    type: 'PUT',
                    data: dataToUpdate,
                    success: function(response) {
                        alert('Data bencana berhasil diperbarui');
                        // Disable editing after saving
                        row.find('.editable').prop('contenteditable', false);
                        row.find('.btn-edit').show(); // Tampilkan tombol Edit lagi
                        row.find('.btn-save').hide(); // Sembunyikan tombol Simpan
                    },
                    error: function(xhr) {
                        alert('Terjadi kesalahan saat memperbarui data bencana');
                    }
                });
            });
        });
    </script>
</body>

</html>

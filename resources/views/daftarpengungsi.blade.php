<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengungsi</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/manajemenpengungsi.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
</head>

<body class="pengungsi-page">
@include('navbar-petugas')

    <!-- TABEL DAFTAR PENGUNGSI -->
    <main>
        <section class="table-container">

            <!-- Menampilkan Pesan Sukses -->
            @if (session('success'))
                <div class="alert alert-success" style="margin-bottom: 20px; padding: 10px; background-color: #d4edda; color: #155724;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tabel Daftar Pengungsi -->
            <table id="pengungsiTable" class="pengungsi-list display">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Usia</th>
                        <th>NIK</th>
                        <th>Alamat</th>
                        <th>Nama Camp</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pengungsiTableBody">
                    @foreach($pengungsi as $p)
                    <tr>
                        <td>{{ $p->id_pengungsi }}</td>
                        <!-- Membuat Nama Pengungsi Menjadi Link ke Halaman Biodata dengan Inline Style -->
                        <td><a href="{{ route('pengungsi.show', $p->id_pengungsi) }}" style="color: black; text-decoration: none;">{{ $p->nama_pengungsi }}</a></td>
                        <td>{{ $p->jenis_kelamin_pengungsi }}</td>
                        <td>{{ $p->usia_pengungsi }}</td>
                        <td>{{ $p->nik_pengungsi }}</td>
                        <td>{{ $p->alamat_pengungsi }}</td>
                        <td>{{ $p->camp->nama_camp ?? '-' }}</td> <!-- Nama Camp atau tanda "-" jika tidak ada -->
                        <td>
                            <!-- Tombol Edit -->
                            <button class="edit-btn btn-edit" data-id="{{ $p->id_pengungsi }}"><i class='bx bx-edit'></i></button>

                            <script>
                                // Tambahkan script untuk mengarahkan ke halaman edit ketika tombol diklik
                                document.querySelectorAll('.btn-edit').forEach(button => {
                                    button.addEventListener('click', function () {
                                        const pengungsiId = this.getAttribute('data-id');
                                        window.location.href = `/pengungsi/${pengungsiId}/edit`; // Sesuaikan URL edit sesuai route di backend
                                    });
                                });
                            </script>
                            <!-- Tombol Delete: Menghapus data pengungsi -->
                            <form action="{{ route('pengungsi.destroy', $p->id_pengungsi) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn" onclick="return confirm('Apakah Anda yakin ingin menghapus pengungsi ini?');"><i class='bx bx-trash'></i></button>
                            </form>
                        </td>                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>

    <!-- DataTables Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            var table = $('#pengungsiTable').DataTable({
                paging: true,
                searching: true,
                dom: 'frtip',
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
            });
            $('#pengungsiTable_filter input').on('keyup', function () {
                table.search(this.value).draw();
            });
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Camp</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @vite(['resources/css/manajemenpengungsi.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
</head>

<body>
@include('navbar-petugas')

    <!-- TABEL DAFTAR CAMP -->
    <main class="daftar-camp-page">
        <section class="camp-table-container">
            <table id="campTable" class="camp-list display">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Camp</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($camps as $camp)
                    <tr>
                        <td>{{ $camp->id_camp }}</td>
                        <td>{{ $camp->nama_camp }}</td>
                        <td>{{ $camp->lokasi }}</td>
                        <td>{{ $camp->status_camp }}</td>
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
            $('#campTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                info: true,
                autoWidth: false,
                responsive: true,
                lengthChange: false
            });
        });
    </script>
</body>
</html>

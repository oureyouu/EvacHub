@include('navbar-admin')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Petugas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            border: none;
            outline: none;
        }

        body, html {
            min-width: 100vh;
            padding: 0px;
            background: #feeed4;
            font-family: 'Montserrat', sans-serif;
            color: black;
        }

        header {
            background: #063048;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 9%;
        }

        .logo {
            font-size: 25px;
            color: #feeed4;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .logo:hover {
            text-shadow: 0 0 25px white;
            transform: scale(1.1);
            color: #feeed4;
            text-decoration: none;
        }

        span {
            color: #c0131e;
        }

        .navbar {
            list-style: none;
        }

        .navbar li {
            display: inline-block;
            padding: 0 20px;
        }

        .navbar li a {
            color: white;
            font-size: 18px;
            text-decoration: none;
            transition: color 0.3s ease; 
            font-weight: 600;
        }

        .navbar li a:hover, 
        .navbar li a:focus, 
        .navbar li a:active {
            color: #c0131e;
            background-color: transparent;
        }

        button {
            padding: 9px 25px;
            background-color: #c0131e;
            border: none;
            border-radius: 50px;
            color: white;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background-color: #770202;
        }

        .navbar li {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #063048;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 5px;
        }

        .navbar li:hover .dropdown-content {
            display: block;
        }

        .dropdown-content a {
            color: white;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover,
        .dropdown-content a:focus,
        .dropdown-content a:active {
            background-color: #c0131e; 
            color: white; 
        }

        .table-wrapper {
            min-width: 100%;
            margin: 0 auto;
            max-width: 2000px;
            padding-top: 20px;
            padding-left: 20px;
        }

        .table {
            table-layout: fixed;
            width: 100%;
            font-size: 14px;
            color: #063048;
            border: none;
            border-spacing: 0;
        }

        table thead {
            background-color: #063048;
            color: white;
        }

        table th, table td {
            border: 2px solid #063048;
            padding: 10px 20px;
            text-align: center;
            overflow: hidden; /* Mencegah overflow */
            text-overflow: ellipsis; /* Menampilkan ... untuk teks yang terlalu panjang */
            white-space: nowrap; /* Mencegah pemecahan baris */
        }

        .aksi-ket {
            color:black;
            font-weight: 400;
        }

        table tbody td {
            padding: 10px 20px;
            border: 2px solid #063048;
        }

        table tbody tr:last-child td:first-child {
\            border-left: 2px solid #063048;
        }

        table tbody tr:last-child td:last-child {
\            border-right: 2px solid #063048;
        }

        .status {
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 5px;
        }

        /* Status terverifikasi */
        .status.verified {
            color: green; /* Ubah warna teks */
        }

        /* Status pending (belum diverifikasi) */
        .status.pending {
            color: orange; /* Ubah warna teks */
        }

        /* Status ditolak */
        .status.rejected {
            color: red; /* Ubah warna teks */
        }


        table tbody tr {
            background-color: white;
            transition: 0.3s ease-in-out;
        }

        .petugas-title {
            text-align: left;
            font-size: 2rem;
            margin-bottom: 20px;
            color: white;
        }

        table tbody tr:nth-child(even) {
            background-color: antiquewhite;
            transition: 0.3s ease-in-out;
        }

        .search-filter {
            padding-top: 40px;
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .search-filter input {
            padding: 10px;
            width: 300px;
            border: 1px solid #063048;
            border-radius: 20px;
        }

        .search-filter select {
            padding: 10px;
            border: 1px solid #063048;
            border-radius: 20px;
            width: 180px;
        }

        /* Spesifik untuk tombol "Lihat Profil", "Edit", dan "Hapus" */
        .btn-view {
            cursor: pointer;
            background-color: #063048; /* Warna background untuk tombol "Lihat Profil" */
            color: white;
            border-radius: 15px;
            padding: 7px 17px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s ease-in-out;
        }

        .btn-terima {
            cursor: pointer;
            background-color: green; /* Warna background untuk tombol "Edit" */
            color: white;
            border-radius: 15px;
            padding: 5px 17px;
            font-weight: bold;
            transition: 0.3s ease-in-out;
        }

        .btn-tolak {
            cursor: pointer;
            background-color: red; /* Warna background untuk tombol "Hapus" */
            color: white;
            border-radius: 15px;
            padding: 4.5px 20px;
            font-weight: bold;
            transition: 0.3s ease-in-out;
        }


        /* Efek hover untuk semua tombol */
        .btn-terima:hover,
        .btn-view:hover,
        .btn-tolak:hover {
            color: white;
            text-decoration: none;
            opacity: 0.7;
            transform: scale(1.05); /* Menambahkan sedikit animasi saat hover */
        }

    </style>
</head>

<body>

    <!-- Bagian Navbar -->
    <div id="navbar-placeholder"></div>

    <div class="container">
        <div class="search-filter">
            <input type="text" id="search" placeholder="Cari Petugas...">
            <select id="filter">
                <option value="all">Semua Status</option>
                <option value="Diterima">Diterima</option>
                <option value="Ditolak">Ditolak</option>
                <option value="Diproses">Diproses</option>
            </select>

        </div>

        <!-- Table List Petugas -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID Petugas</th>
                        <th>Nama</th>
                        <th>Camp</th>
                        <th>Status Verifikasi</th>
                        <th>Aksi</th>
                        <th>Tanggal Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id_user }}</td>
                        <td>{{ $user->nama_user }}</td>
                        <td>{{ $user->camp_id_camp }}</td>
                        <td>
                            <span class="status
                                {{ $user->status_pengajuan == 'ditolak' ? 'rejected' : ($user->status_pengajuan == 'diproses' ? 'pending' : 'verified') }}">
                                {{ ucfirst($user->status_pengajuan ?? 'unknown') }}
                            </span>
                        </td>
                        <td>
                            @if (strtolower($user->status_pengajuan) == 'diproses')
                                <a href="{{ route('profile', $user->id_user) }}" class="btn-view">Lihat Profil</a>
                            
                                <form action="{{ route('verif.verify', $user->id_user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi petugas ini?');">
                                    @csrf
                                    <button type="submit" class="btn-terima">Verifikasi</button>
                                </form>

                                <form action="{{ route('verif.reject', $user->id_user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menolak petugas ini?');">
                                    @csrf
                                    <button type="submit" class="btn-tolak">Tolak</button>
                                </form>
                            @else
                                <span class="aksi-ket">Tidak Tersedia</span>
                            @endif
                        </td>
                        <td>
                            @if ($user->status_pengajuan == 'ditolak')
                                Tidak Diverifikasi
                            @elseif ($user->status_pengajuan == 'diproses')
                                Belum Diverifikasi
                            @else
                                {{ $user->tanggal_verifikasi ? $user->tanggal_verifikasi->format('d-m-Y') : 'Belum Diverifikasi' }}
                            @endif
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6">Tidak ada petugas ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</body>

</html>

<script>
    $(document).ready(function() {
        function checkNoResults() {
            // Cek apakah ada baris yang terlihat
            var visibleRows = $('tbody tr:visible');
            var noResultsMessage = $('#no-results');

            // Tampilkan pesan jika tidak ada baris yang terlihat, kecuali untuk pesan "Tidak ada petugas ditemukan."
            if (visibleRows.length === 0) {
                noResultsMessage.show(); // Tampilkan pesan
            } else {
                noResultsMessage.hide(); // Sembunyikan pesan
            }
        }

        $('#search').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
            checkNoResults(); // Cek hasil pencarian
        });

        $('#filter').on('change', function() {
            var selectedStatus = $(this).val();
            $('tbody tr').show(); // Tampilkan semua baris terlebih dahulu
            if (selectedStatus !== 'all') {
                $('tbody tr').filter(function() {
                    var statusText = $(this).find('td:nth-child(4) .status').text().trim().toLowerCase(); // Ambil teks status
                    return statusText !== selectedStatus.toLowerCase(); 
                }).hide();
            }
            checkNoResults(); // Cek hasil penyaringan
        });
    });

</script>




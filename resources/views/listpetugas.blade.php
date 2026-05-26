@include('navbar-admin')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Petugas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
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
            color: #feeed4;
            text-decoration: none;
            text-shadow: 0 0 25px white;
            transform: scale(1.1);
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
            font-weight: 600;
            color: white;
            font-size: 18px;
            text-decoration: none;
            transition: color 0.3s ease; 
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
            padding-top: 10px;
            padding-left: 50px;
        }

        .table-wrapper {
            width: 100%;
            margin: 0 auto;
            max-width: 2000px;
            padding: 20px;
        }

        .table {
            table-layout: fixed;
            width: 100%;
            font-size: 14px;
            color: #063048;
            border: none;
            border-spacing: 10px;
        }

        table thead {
            background-color: #063048;
            color: white;
        }

        table th, table td {
            border: 2px solid #063048;
            padding: 10px 15px;
            text-align: center;
            overflow: hidden; /* Mencegah overflow */
            text-overflow: ellipsis; /* Menampilkan ... untuk teks yang terlalu panjang */
            white-space: nowrap; /* Mencegah pemecahan baris */
        }

        table tbody td {
            padding: 20px 40px;
            border: 2px solid #063048;
        }

        table tbody tr:last-child td:first-child {
            border-left: 2px solid #063048;
        }

        table tbody tr:last-child td:last-child {
            border-right: 2px solid #063048;
        }


        table tbody tr {
            background-color: white;
            transition: 0.3s ease-in-out;
        }

        table tbody tr:nth-child(even) {
            background-color: antiquewhite;
            transition: 0.3s ease-in-out;
        }

        .petugas-title {
            text-align: left;
            font-size: 2rem;
            margin-bottom: 20px;
            color: white;
        }

        .search-filter {
            padding-top: 40px;
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .search-filter input[type="text"] {
            padding: 10px;
            width: 300px; /* Lebar input pencarian */
            border: 1px solid #063048; /* Warna border */
            border-radius: 20px; /* Sudut membulat */
            font-size: 16px; /* Ukuran font */
            transition: border-color 0.3s; /* Transisi untuk efek hover */
        }

        .search-filter input[type="text"]:focus {
            border-color: #063048; /* Warna border saat fokus */
            outline: none; /* Menghilangkan outline default */
        }

        .search-filter select {
            padding: 10px;
            border: 1px solid #063048; /* Warna border */
            border-radius: 20px; /* Sudut membulat */
            width: 180px; /* Lebar select */
            font-size: 16px; /* Ukuran font */
            transition: border-color 0.3s; /* Transisi untuk efek hover */
        }

        .search-filter select:focus {
            border-color: #063048; /* Warna border saat fokus */
            outline: none; /* Menghilangkan outline default */
        }

        /* Spesifik untuk tombol "Lihat Profil", "Edit", dan "Hapus" */
        .btn-view {
            text-decoration: none;
            cursor: pointer;
            background-color: #063048; /* Warna background untuk tombol "Lihat Profil" */
            color: white;
            border-radius: 15px;
            padding: 7px 17px;
            font-weight: bold;
            transition: 0.3s ease-in-out;

        }

        /* Efek hover untuk semua tombol */
        .btn-view:hover {
            text-decoration: none;
            color: white;
            opacity: 0.8;
            transform: scale(1.05); /* Menambahkan sedikit animasi saat hover */
        }

        /* New styles to maintain table size */
        .table tbody {
            min-height: 100px; /* Set a minimum height for the table body */
            display: block; /* Make the tbody a block element to apply height */
            overflow-y: auto; /* Enable vertical scrolling if needed */
            max-height: 300px; /* Set a maximum height */
        }

        .table thead, .table tbody tr {
            display: table; /* Reset the display of thead and tbody rows */
            table-layout: fixed; /* Ensure fixed layout */
            width: 100%; /* Ensure it takes the full width */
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
                <option value="all">Semua Camp</option>
                @foreach ($camps as $camp)
                    <option value="{{ $camp->id_camp }}">{{ $camp->nama_camp }}</option>
                @endforeach
            </select>


        </div>

        <!-- Table List Petugas -->
        <div class="table-wrapper">
            <table id="petugas-table"> <!-- Add the ID here -->
                <thead>
                    <tr>
                        <th>ID Petugas</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Camp</th>
                        <th>Nomor Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr data-camp="{{ $user->camp_id_camp }}"> <!-- Add data-camp attribute for filtering -->
                            <td>{{ $user->id_user }}</td>
                            <td>{{ $user->nama_user }}</td>
                            <td>{{ $user->nik_user }}</td>
                            <td>{{ $user->camp_id_camp }}</td>
                            <td>{{ $user->nomortelepon_user }}</td>
                            <td>
                                <a href="{{ route('profile', $user->id_user) }}" class="btn-view">Lihat Profil</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Tidak ada petugas ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <script>
                $(document).ready(function() {
                    // Filter function
                    function filterTable() {
                        const searchValue = $('#search').val().toLowerCase();
                        const filterValue = $('#filter').val();
                        let hasVisibleRows = false; // Flag to check if there are any visible rows

                        $('#petugas-table tbody tr').filter(function() {
                            // Get all cell text for the current row
                            const rowData = $(this).find('td').map(function() {
                                return $(this).text().toLowerCase(); // Convert to lowercase for case-insensitive comparison
                            }).get(); // Convert jQuery object to array

                            // Check if any cell matches the search value
                            const matchesSearch = rowData.some(cell => cell.includes(searchValue));

                            // Get the camp ID from the data attribute
                            const camp = $(this).data('camp');
                            const matchesFilter = filterValue === 'all' || camp == filterValue;

                            // Show or hide the row based on matches
                            const isVisible = matchesSearch && matchesFilter;
                            $(this).toggle(isVisible);

                            // Update the flag if the row is visible
                            if (isVisible) {
                                hasVisibleRows = true;
                            }
                        });

                        // Show or hide the message if no rows are visible
                        if (!hasVisibleRows) {
                            $('#petugas-table tbody').append('<tr><td colspan="6">Tidak ada petugas ditemukan.</td></tr>');
                        } else {
                            $('#petugas-table tbody tr:has(td:contains("Tidak ada petugas ditemukan."))').remove();
                        }
                    }

                    // Event listeners
                    $('#search').on('input', filterTable); // On input search
                    $('#filter').on('change', filterTable); // On filter change
                });
            </script>
        </div>
    </div>
</body>
</html>

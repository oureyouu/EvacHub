<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengungsi</title>
    @vite(['resources/css/manajemenpengungsi.css', 'resources/js/app.js'])
</head>

<body class="add-pengungsi-page">

    <!-- NAVBAR -->
    <header>
        <a href="#" class="logo">Evac<span>Hub</span></a>
        <nav>
            <ul class="navbar">
            <li>
                <a href="#" onclick="toggleDropdown(event, this)">Informasi</a>
                    <div class="dropdown-content">
                        <a href="/berita">Update</a>
                        <a href="/previewlaporan">Laporan</a>
                    </div>
                </li>
                <li>
                <a href="#" onclick="toggleDropdown(event, this)">Petugas</a>
                    <div class="dropdown-content">
                        <a href="/list-petugas">List petugas</a>
                        <a href="/verif">Verifikasi</a>
                    </div>
                </li>
                <li>
                    <a href="#" onclick="toggleDropdown(event, this)">Maps</a>
                    <div class="dropdown-content">
                        <a href="/UpdateBencana">Add Bencana</a>
                        <a href="/bencana">Update Bencana</a>
                        <a href="/maps-a">Maps</a>
                    </div>
                </li>
                <li>
                    <a href="#" onclick="toggleDropdown(event, this)">Dashboard</a>
                    <div class="dropdown-content">
                        <a href="/dashboard-a-umum">Dashboard Umum</a>
                        <a href="/user/dashboard-admin">Dashboard Admin</a>
                    </div>
                </li>
            </ul>
        </nav>
        <a class="cta" href="/"><button>Logout</button></a>
    </header>

    </body>
</html>
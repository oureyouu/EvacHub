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
                    <a href="#" onclick="toggleDropdown(event, this)">Pengungsi</a>
                    <div class="dropdown-content">
                        <a href="/daftarpengungsi">Daftar Pengungsi</a>
                        <a href="/addpengungsi">Add Pengungsi</a>
                        <a href="/daftarcamp">Daftar Camp</a>
                    </div>
                </li>
                <li>
                    <a href="#" onclick="toggleDropdown(event, this)">Logistik</a>
                    <div class="dropdown-content">
                        <a href="/daftarlogistik">Daftar Logistik</a>
                        <a href="/addlogistik">Add Logistik Baru</a>
                        <a href="/formdistribusi">Form Distribusi Logistik</a>
                        <a href="/daftardistribusi">Daftar Pendistribusian ke Camp</a>
                        <a href="/stokpercamp">Stok Logistik per Camp</a>
                    </div>
                </li>
                
                <li>
                    <a href="#" onclick="toggleDropdown(event, this)">Dashboard</a>
                    <div class="dropdown-content">
                        <a href="/dashboard-p-umum">Dashboard Umum</a>
                        <a href="/user/dashboard-petugas">Dashboard Petugas</a>
                    </div>
                </li>
                <li><a href="/laporan">Laporan</a><li>
            </ul>
        </nav>
        <a class="cta" href="/"><button>Logout</button></a>
    </header>

    </body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Laporan</title>
    <link rel="stylesheet" href="css/previewlaporanadmin.css">
    <link href='https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap' rel='stylesheet'>
    <style>
    /* Global Styling */
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body, html {
        min-height: 100vh;
        margin: 0;
        padding: 0;
        font-family: 'Montserrat', sans-serif;
        background: #feeed4; /* Light background color for consistency */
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
        color: #c0131e;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .logo:hover {
        text-shadow: 0 0 25px white;
        transform: scale(1.1);
    }

    span {
        color: #feeed4;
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
        transition: 0.3s;
    }

    button:hover {
        background-color: #770202;
    }

    /* Specific Preview Laporan Page Styling */
    .preview-laporan .news-container {
        padding: 20px;
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }

    .preview-laporan .news-item {
        border-collapse: collapse;
        width: 100%;
        margin: auto; /* Centering the table */
    }

    .preview-laporan .news-item th, .preview-laporan .news-item td {
        font-size: 14px;
        padding: 12px 15px; /* Adjusted padding for better spacing */
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .preview-laporan .news-item th {
        background-color: #063048;
        color: white;
    }

    .preview-laporan .news-item td {
        background-color: white;
    }

    .preview-laporan .news-item tr:hover {
        background-color: #f2f2f2;
    }

    /* Responsive Styling */
    @media (max-width: 768px) {
        .preview-laporan .news-item {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
    }

    </style>
</head>
<body class="preview-laporan">
    @include('navbar-admin')

    <!-- Content Area -->
    <main>
        <div class="news-container">
            <table class="news-item">
                <thead>
                    <tr>
                        <th>ID Berita</th>
                        <th>Judul Berita</th>
                        <th>Kategori</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>001</td>
                        <td>Contoh Berita 1</td>
                        <td>Bencana</td>
                        <td>
                            <button class="approve-btn" style="background-color: #FF2c2c; color: white;">Edit</button>
                            <button class="approve-btn" style="background-color: #90EE90; color: white;">Approve</button>
                        </td>
                    </tr>
                    <tr>
                        <td>002</td>
                        <td>Contoh Berita 2</td>
                        <td>Kegiatan</td>
                        <td>
                        <button class="approve-btn" style="background-color: #FF2c2c; color: white;">Edit</button>
                        <button class="approve-btn" style="background-color: #90EE90; color: white;">Approve</button>
                        </td>
                    </tr>
                    <!-- Tambahkan lebih banyak baris sesuai dengan data yang ada -->
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>


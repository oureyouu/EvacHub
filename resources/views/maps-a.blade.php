@include('navbar-admin')

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <meta charset="UTF-8">
    <title>Masyarakat View</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        #map { height: 500px; width: 100%; }
    </style>
</head>

<body>

    <div id="navbar-placeholder"></div>


    <!-- Container untuk peta -->
    <section>
        <h4 class="map-title">Siaga Bencana</h4>
        <div class="map-container">
            <div id="map"></div>
        </div>
    </section>


    <section class="camp" id="camp">
    <h4 class="map-title">List Camp</h4>
        <div class="wrapper-camp">
            @foreach($camps as $camp)
                <div class="camp-item" data-bencana-id-bencana="{{ $camp->bencana_id_bencana }}">
                    <h2 class="heading">{{ $camp->nama_camp }}</h2>
                    <div class="camp-info">
                        <p>Lokasi: <span class="highlight">{{ $camp->lokasi }}</span></p>
                        <p>Status: <span class="highlight">{{ $camp->status_camp }}</span></p>
                        <p>Kapasitas: <span class="highlight">{{ $camp->kapasitas }}</span></p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>


    <section>
    <h4 class="stat-title">Data Statistik Utama</h4>
        <div class="statistika-1">
            <div class="statistika-2">
                <div class="statik-header">Jumlah Bencana</div>
                <div class="statik-content">25</div>
            </div>
            <div class="statistika-2">
                <div class="statik-header">Bencana Aktif</div>
                <div class="statik-content">5</div>
            </div>
            <div class="statistika-2">
                <div class="statik-header">Jumlah Camp</div>
                <div class="statik-content">20</div>
            </div>
            <div class="statistika-2">
                <div class="statik-header">Jumlah Pengungsi</div>
                <div class="statik-content">12.000</div>
            </div>
        </div>
    </section>
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // Initialize the map and set its view to a default location
        const map = L.map('map').setView([-2.5, 118], 5);

        // Add a tile layer (the background map) from OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Fetch data from your API
        fetch('http://127.0.0.1:8000/api/bencana')
            .then(response => response.json())
            .then(data => {
                console.log(data); // Log data to check its structure
                data.forEach(item => {
                    const latitude = parseFloat(item.latitude);
                    const longitude = parseFloat(item.longitude);

                    // Log the latitude and longitude for debugging
                    console.log('Latitude:', latitude, 'Longitude:', longitude);

                    // Ensure valid latitude and longitude are passed in reversed order
                    if (!isNaN(latitude) && !isNaN(longitude)) {
                        // Add a marker for each disaster (bencana)
                        const marker = L.marker([longitude, latitude]).addTo(map)
                            .bindPopup(`<b>${item.nama_bencana}</b><br>
                                        Magnitude: ${item.magnitudo}<br>
                                        Location: ${item.lokasi}<br>
                                        Status: ${item.status}<br>
                                        Description: ${item.deskripsi}`);

                        // Add a click event to the marker to filter camps
                        marker.on('click', () => {
                            // Get the id_bencana of the clicked marker
                            const id_bencana = item.id_bencana;

                            // Filter camps based on id_bencana
                            filterCampsByIdBencana(id_bencana);
                        });
                    }
                });
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });

        // Function to filter camps based on id_bencana
        function filterCampsByIdBencana(id_bencana) {
            // Fetch all camp elements (assuming they are rendered by Blade)
            const campItems = document.querySelectorAll('.camp-item');

            // Loop through each camp and show/hide based on id_bencana
            campItems.forEach(camp => {
                const campIdBencana = camp.getAttribute('data-bencana-id-bencana'); // Assuming data-id-bencana is set on each camp

                if (campIdBencana === id_bencana.toString()) {
                    // Show the camp if it matches the clicked marker's id_bencana
                    camp.style.display = 'block';
                } else {
                    // Hide the camp if it doesn't match
                    camp.style.display = 'none';
                }
            });
        }


    </script>


</body>
</html>


    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');

        /* Gaya dasar untuk seluruh halaman */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            border: none;
            outline: none;
            font-family: Montserrat;
        }

        body, html {
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: #feeed4;
            background-size: cover;
            background-attachment: relative;
            background-repeat: repeat;
            background-position: center;
        }

        a {
            color: white;
            font-family: Montserrat;
            font-weight: 600;
            font-size: 18px;
            text-decoration: none;
        }

        a {
        color: white;
        font-family: Montserrat;
        font-weight: 600;
        font-size: 18px;
        text-decoration: none;
        }


        header{
        top: 0;
        margin-top: 0;
        background: #063048;
        z-index: 100;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 9%;
        left: 0;
        }


        .logo {
            font-size: 25px;
            color: #c0131e;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .logo:hover{
            color: #c0131e;
            text-shadow: 0 0 25px white;
            transform: scale(1.1);
        }

        span{
            color: #feeed4;
        }

        .navbar{
            list-style: none;
        }

        .navbar li{
            display: inline-block;
            padding: 0px 20px;
        }

        .navbar li a{
            transition: all 0.3s ease 0s;
        }

        .navbar a.active{
            color: #c0131e; /* Highlight the active page in red */
            font-weight: bold;
        }

        .navbar li a:hover{
            color: #c0131e;
        }

        button {
            padding: 9px 25px;
            background-color: #c0131e;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            color: white;
            transition: all 0.3s ease 0s;
            font-family: Montserrat;
            font-weight: 600;
            font-size: 18px;
            text-decoration: none;
        }

        button:hover {
            background: #770202;
        }


        .map-container {
            display: flex;
            border-radius: 5px;
            justify-content: center;
            align-items: center;
            margin: 1rem auto;
            width: 90%; /* Atur lebar container */
            height: 509px; /* Atur tinggi container */
            border: 5px solid #770202; /* Tambahkan border jika diperlukan */
        }

        .map-title {
            font-size: 24px; /* Atur ukuran font sesuai kebutuhan */
            font-weight: bold; /* Mengatur ketebalan font */
            color: #770202;
            padding-left: 70px;
            margin: 20px 0;
        }

        /* Style untuk wrapper dan search box */
        .wrapper {
            display: flex;
            justify-content: center;
            margin: 30px 0; /* Margin antara peta dan search box */
        }

        .search_box {
            width: 1050px;
            background: #fff;
            border-radius: 30px;
            border: 3px solid #770202;
            height: 55px;
            display: flex;
            padding: 5px;
            box-shadow: 0 8px 6px -10px #770202;
        }

        .wrapper .search_box .dropdown{
            width: 150px;
            border-right: 2px solid #770202;
            color: #770202;
            position: relative;
            cursor: pointer;
        }

        .wrapper .search_box .dropdown .default_option{
            text-transform: uppercase;
            padding: 12px 12px;
            font-size: 15px;
        }

        .wrapper .search_box .dropdown ul{
            position: absolute;
            top: 55px;
            left: -15px;
            background: white;
            width: 180px;
            border-radius: 5px;
            padding: 25px;
            display: none;
            list-style: none; /* Tambahkan ini untuk menghilangkan bullet points */
            box-shadow: 8px 8px 6px -10px #b3c6ff;
        }

        .wrapper .search_box .dropdown ul.active{
            display: block;
        }

        .wrapper .search_box .dropdown ul li{
            padding-bottom: 10px;
        }

        .wrapper .search_box .dropdown ul li:last-child{
            padding-bottom: 0;
        }

        .wrapper .search_box .dropdown ul li:hover{
            color: #c0131e;

        }

        .wrapper .search_box .dropdown:before {
            content: "";
            position: absolute;
            top: 18px;
            right: 8px;
            border: 8px solid;
            border-color: #770202 transparent transparent transparent; /* Ganti warna di sini */
        }

        .wrapper .search_box .search_field{
            width: 350px;
            height: 100%;
            position: relative;
        }

        .wrapper .search_box .search_field .input{
            width: 100%;
            height: 100%;
            border: 0px;
            font-size: 16px;
            padding-left: 50px;
            padding-right: 38px;
            color: #770202;
        }

        .wrapper .search_box .search_field .fas{
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 22px;
            color: #770202; /* Warna ikon pencarian */
            cursor: pointer;
        }

        ::-webkit-input-placeholder { /* Chrome/Opera/Safari */
            color: #770202;
        }
        ::-moz-placeholder { /* Firefox 19+ */
            color: #770202;
        }
        :-ms-input-placeholder { /* IE 10+ */
            color: #770202;
        }

        .wrapper-camp {
            display: grid;
            grid-template-columns: repeat(1, 1fr); /* 1 column */
            gap: 1rem;
            justify-items: center; /* Align items horizontally */
        }

        .camp-item {
            height: 100px; /* Sesuaikan tinggi jika perlu */
            width: 1050px;
            background: white;
            border: 3px solid #770202;
            border-radius: 2rem;
            padding: 20px;
            cursor: pointer;
            display: flex;
            flex-direction: column; /* H2 di atas P */
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 1rem; /* Jarak antara H2 dan informasi */
            color: #770202;
            transition: 0.4s ease-in-out;
        }

        .camp-item:hover {
            border: 3px solid #770202;
            transform: translateY(-8px) scale(1.02);
        }

        .camp-info {
            font-weight: 700;
            display: flex; /* P berada di samping */
            justify-content: space-between; /* Membagi ruang antara P */
            width: 100%; /* Atur lebar agar P menyebar */
        }

        .camp-info p {
            margin: 0; /* Menghilangkan margin default */
            flex: 1; /* Membuat P bisa tumbuh */
            text-align: center; /* Atur teks P ke kiri */
            color: #770202;
            font-weight: bold;
        }

        .highlight {
            color: #770202; /* Ganti dengan warna yang diinginkan untuk teks di dalam span */
            font-weight: 500; /* Opsional: menebalkan teks */
        }

        .stat-title {
            font-size: 24px; /* Atur ukuran font sesuai kebutuhan */
            font-weight: bold; /* Mengatur ketebalan font */
            color: #063048;
            padding-top: 70px;
            padding-left: 520px;
            margin: 10px 0px;
        }

        .statistika-1 {
            position: center;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            padding : 40px 40px;
            max-width: 900px;
            margin: 0 auto;
            background : #063048;
            border-radius: 10px;
        }
        .statistika-2 {
            cursor: pointer;
            transition: 0.3s ease-in-out;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .statik-header {
            background-color: #80aec9;
            color: black;
            padding: 30px;
            font-size: 18px;
            font-weight: bold;
        }
        .statik-content {
            height: 150px;
            padding: 45px;
            color: #063048;
            font-weight: 500;
            text-align: center;
            font-size: 50px;
        }

        .statistika-2:hover {
            transform: translateY(-8px) scale(1.02);
        }



    </style>


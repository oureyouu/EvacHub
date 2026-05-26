<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Masyarakat View</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    @include('navbar-masyarakat')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');

    *{
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        border: none;
        outline: none;
    }

    .body, html {
        min-height: 0;
        margin: 0;
        padding: 0;
        background: #feeed4;
        background-size: cover;
        background-attachment: fixed;
        background-repeat: no-repeat;
        background-position: center;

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
        color: #fff;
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

    .navbar li a:hover{
        color: #c0131e;
    }

    .navbar a.active{
    color: #c0131e; /* Highlight the active page in red */
    font-weight: bold;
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
</style>

    <div class="search-bar-container">
        <div class="search-bar mt-4">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" class="form-control" id="search-input" placeholder="Cari judul berita...">
            <i class="fa-solid fa-circle-xmark delete-icon" style="display: none;"></i>
        </div>
    </div>

<style>
     .search-bar-container {
        display: flex;
        justify-content: center; /* Memusatkan search bar */
        width: 80%; /* Membuat container full width */
        position: relative;
        margin: 0 auto;
    }

    .search-bar {
        margin-top: 50px;
        width: 75%; /* Mengatur lebar container search bar (kamu bisa sesuaikan) */
        padding: 15px; /* Mengurangi padding untuk menyesuaikan tinggi */
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease-in-out;
        outline: 2px solid #c0131e;
        flex-direction: column;
    }

    .search-bar i {
        position: absolute;
        font-size: 18px;
        cursor: pointer;
    }

    .search-icon {
        left: 15.5%;
        top: 63%;
        font-size: 18px;
        color: #555;
    }

    .fa-circle-xmark {
        right: 150px; /* Posisikan ikon delete di sebelah kanan */
        top: 73px;
        color: #a5a5a5;
    }

    .fa-circle-xmark:hover {
        color: #ff6b6b;
    }
    .form-label{
        font-size: 18px;
        margin: 10px;
        color: #333;
        font-weight: bold;
        font-family: Montserrat;
    }
    .form-control {
        padding-left: 40px; /* Geser placeholder ke kanan */
        height: 35px; /* Atur tinggi input */
        border-radius: 5px;
        border: 1px solid #ced4da;
        font-size: 16px;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        background-color: #fff;
        font-family: Montserrat;
        width: 100%;
        margin: 0 auto;
    }
</style>

</style>

    <div class="news-container">
        <div class="news-item">
            <a href="/slug-berita-1">
                <img src="images/gempa.jpeg" alt="Berita 1">
                <h3>Contoh berita1</h3>
            </a>
            <span class="category">Bencana</span>
        </div>

        <div class="news-item">
            <a href="/slug-berita-2">
                <img src="images/gempa.jpeg" alt="Berita 2">
                <h3>Contoh berita2</h3>
            </a>
            <span class="category">Bencana2</span>
        </div>

        <div class="news-item">
            <a href="/slug-berita-3">
                <img src="images/gempa.jpeg" alt="Berita 3">
                <h3>Contoh berita3</h3>
            </a>
            <span class="category">Bencana3</span>
        </div>

        <div class="news-item">
            <a href="/slug-berita-4">
                <img src="images/gempa.jpeg" alt="Berita 4">
                <h3>Contoh berita4</h3>
            </a>
            <span class="category">Bencana4</span>
        </div>
        <div class="news-item">
            <a href="/slug-berita-5">
                <img src="images/gempa.jpeg" alt="Berita 5">
                <h3>Contoh berita5</h3>
            </a>
            <span class="category">Bencana5</span>
        </div>

        <div class="news-item">
            <a href="/slug-berita-6">
                <img src="images/gempa.jpeg" alt="Berita 6">
                <h3>Contoh berita6</h3>
            </a>
            <span class="category">Bencana6</span>
        </div>
    </div>

   
    

    <style>
    /* Container untuk seluruh news item */
    .news-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Setiap news item (berita) */
    .news-item {
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: #fff;
        transition: transform 0.3s ease;
    }

    .news-item:hover {
        transform: scale(1.03);
    }

    /* Gambar berita */
    .news-item img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }

    /* Judul berita */
    .news-item h3 {
        font-size: 18px;
        margin: 10px;
        color: #333;
        font-weight: bold;
    }

    /* Kategori dan waktu */
    .news-item {
        font-size: 14px;
        color: #666;
        margin: 10px;
    }

    .category {
        color: red;
        font-family: Montserrat;
        font-weight: bold;
        margin: 10px;
    }
    </style>

    <script>
        const searchInput = document.getElementById('search-input');
        const deleteIcon = document.querySelector('.delete-icon');

        searchInput.addEventListener('input', function() {
            if (this.value.length > 0) {
                deleteIcon.style.display = 'block';
            } else {
                deleteIcon.style.display = 'none';
            }
        });

        deleteIcon.addEventListener('click', function() {
            searchInput.value = '';
            deleteIcon.style.display = 'none';
            searchInput.focus();
        });

        document.getElementById('search-input').addEventListener('input', function() {
            const query = this.value;
            const method = document.getElementById('method').value;

            if (query.length > 2) {
                fetch(`/search?query=${encodeURIComponent(query)}&method=${encodeURIComponent(method)}`)
                .then(response => response.json())
                .then(data => {
                    let resultsDiv = document.getElementById('results');
                    resultsDiv.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            const resultItem = `<div class="mt-2">
                                <a href="${item.url}" target="_blank">${item.title}</a>
                            </div>`;
                            resultsDiv.innerHTML += resultItem;
                        });
                    } else {
                        resultsDiv.innerHTML = '<p class="text-muted">Tidak ada hasil yang ditemukan.</p>';
                    }
                });
            } else {
                document.getElementById('results').innerHTML = '';
            }
            document.querySelector('.delete-icon').addEventListener('click', function() {
                document.getElementById('search-input').value = '';
            });

        });
    </script>

</body>
</html>
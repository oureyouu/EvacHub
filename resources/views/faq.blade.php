@include('navbar-admin')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kontak</title>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Montserrat, sans-serif;
        }

        html, body {
            min-height: 0;
            margin: 0;
            padding: 0;
            background: #feeed4;
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-position: center;
            overflow-x: hidden;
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

        /* Existing styles */
        .kontak-container {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .kontak-wrapper {
            width: 100%;
            max-width: 1100px;
            padding: 20px 10px;
            overflow: hidden;
        }

        .kontak-title {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 20px;
            color: #063048;
        }

        .kontak-list .kontak-img {
            width: 100%;
            max-width: 12rem;
            border-radius: 50%;
            border: 3px solid #92a8d1;
        }

        .kontak-list .kontak-item {
            user-select: none;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: white;
            padding: 15px;
            border-radius: 12px;
            width: 100%;
            max-width: 300px;
            height: auto;
            text-decoration: none;
            border: 2px solid transparent;
            transition: 0.2s ease;
        }

        .kontak-list .kontak-item:hover {
            border-color: red;
        }

        .kontak-item .camp1 {
            color: white;
            padding: 8px 16px;
            font-size: 0.95rem;
            font-weight: 500;
            margin: 16px 0 18px;
            background: blue;
            width: fit-content;
            border-radius: 50px;
        }

        .kontak-item .camp1.dua { background: purple; }
        .kontak-item .camp1.tiga { background: purple; }
        .kontak-item .camp1.empat { background: green; }
        .kontak-item .camp1.lima { background: pink; }

        .namanya {
            font-size: 1.19rem;
            color: black;
            font-weight: 600;
            text-align: center;
        }

        .nomornya {
            font-size: 1rem;
            color: grey;
            text-align: center;
        }

        .kontak-wrapper .swiper-pagination-bullet {
            height: 13px;
            width: 13px;
            opacity: 0.5;
            background: #063048;
        }

        .kontak-wrapper .swiper-pagination-bullet-active {
            opacity: 1;
        }

        .kontak-wrapper .swiper-button-prev,
        .kontak-wrapper .swiper-button-next {
            color: #063048;
        }

        @media screen and (max-width: 768px) {
            .kontak-wrapper .swiper-button-prev,
            .kontak-wrapper .swiper-button-next {
                display: none;
            }
        }
    </style>
</head>
<body>
    <section class="kontak">
        <div class="kontak-container">
            <h1 class="kontak-title">Daftar Kontak</h1>
            <div class="kontak-wrapper swiper">
                <ul class="kontak-list swiper-wrapper">
                    <li class="kontak-item swiper-slide">
                        <img src="{{ asset('images/foto1.jpeg') }}" alt="" class="kontak-img">
                        <p class="camp1">Camp 1</p>
                        <h2 class="namanya">Raissa Dinda</h2>
                        <h3 class="nomornya">+87423472183</h3>
                    </li>
                    <li class="kontak-item swiper-slide">
                        <img src="{{ asset('images/foto1.jpeg') }}" alt="" class="kontak-img">
                        <p class="camp1 dua">Camp 2</p>
                        <h2 class="namanya">Sarah Johnson</h2>
                        <h3 class="nomornya">+85612345678</h3>
                    </li>
                    <li class="kontak-item swiper-slide">
                        <img src="{{ asset('images/foto1.jpeg') }}" alt="" class="kontak-img">
                        <p class="camp1 tiga">Camp 3</p>
                        <h2 class="namanya">Michael Brown</h2>
                        <h3 class="nomornya">+89876543210</h3>
                    </li>
                    <li class="kontak-item swiper-slide">
                        <img src="{{ asset('images/foto1.jpeg') }}" alt="" class="kontak-img">
                        <p class="camp1 empat">Camp 4</p>
                        <h2 class="namanya">Emily Davis</h2>
                        <h3 class="nomornya">+81234567890</h3>
                    </li>
                    <li class="kontak-item swiper-slide">
                        <img src="{{ asset('images/foto1.jpeg') }}" alt="" class="kontak-img">
                        <p class="camp1 lima">Camp 5</p>
                        <h2 class="namanya">David Wilson</h2>
                        <h3 class="nomornya">+82345678901</h3>
                    </li>
                </ul>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Menggunakan jQuery untuk memuat file navbar
            $("#navbar-placeholder").load("navbar.blade.php", function(response, status, xhr) {
            if (status == "error") {
                console.log("Error loading file: " + xhr.status + " " + xhr.statusText);
            }
        });

        new Swiper('.kontak-wrapper', {
            loop: true,
            spaceBetween: 30,
            slidesPerView: 'auto',
            centeredSlides: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                0: {
                    slidesPerView: 1,
                    centeredSlides: true,
                },
                640: {
                    slidesPerView: 2,
                    centeredSlides: false,
                },
                1024: {
                    slidesPerView: 3,
                    centeredSlides: false,
                },
            },
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Edit berita</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body>
@include('navbar-masyarakat')

    <div class="berita-container">
        @yield('content')
    </div>

    <style>
        /* Import Google Font */
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');

        body, html {
            min-height: 0;
            margin: 0;
            padding: 0;
            background: #feeed4;
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-position: center;
        }
        .berita-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-color: #063048; /* Background gelap semi-transparan */
            padding: 20px;
            border-radius: 10px;
            max-width: 1000px; /* Batas maksimal lebar */
            width: 80%;
            margin: 30px auto 20px auto; /* Untuk memusatkan container jika lebih kecil dari 1000px */
        }

        .berita-header {
            font-family: Montserrat;
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
            background-color: #063048;
        }
         /*index styling*/
        .card-berita{
            background-color: #063048; /* Background gelap semi-transparan */
            padding: 20px;
            border-radius: 10px;
            width: 800px;
            margin: 0 auto 20px auto; /* Untuk memusatkan container jika lebih kecil dari 1000px */

        }

        .submit-btn {
            background-color: #063048;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 1rem;
            font-family: Montserrat;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn {
            background-color: #063048;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 1rem;
            font-family: Montserrat;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #00A57C;
        }

        .berita-body {
            margin-top: 20px;
        }

        .mb-3 label {
            font-family: Montserrat;
            font-size: 1rem;
            color: #fff;
            max-width: 800px; /* Agar teks tidak terlalu lebar */
            line-height: 1.6;
        }

        .table {
            font-family: "Montserrat", sans-serif;
            font-size: 1rem;
            color: #fff;
            width: 850px;
            max-width: 1000px; /* Agar teks tidak terlalu lebar */
            line-height: 1.6;
            border-collapse: collapse; /* Agar border tidak ada jarak antar sel */
        }


        .row {
            font-family: "Outfit", sans-serif;
            font-size: 1rem;
            color: #fff;
            max-width: 800px; /* Agar teks tidak terlalu lebar */
            line-height: 1.6;
        }

        .alert {
            font-family: Montserrat;
            font-size: 1rem;
            color: #4bb543;
            max-width: 800px; /* Agar teks tidak terlalu lebar */
            line-height: 1.6;
        }

        .form-label {
            font-weight: bold;
            color: white;
            margin-bottom: 5px;
        }

        input.form-control,
        textarea.form-control {
            background-color: white;
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
        }

        input.form-control:focus,
        textarea.form-control:focus {
            outline: none;
            border-color: #28a745; /* Green border when focused */
        }

        /* Search Bar Styling */
        .search-bar-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
        }

        .search-bar {
            position: absolute;
            display: flex;
            align-items: center;
            width: 68%;
            max-width: 1000px;
            background-color: #f8f9fa;
            padding: 5px;
            margin-top:10px;
            border-radius: 5px;
        }

        .search-bar .form-control {
            max-width: 1000px;
            width: 100%;
            border: none;
            outline: none;
            padding-left: 35px;
        }

        .search-icon {
            position: absolute;
            left: 2%;
        }

        .delete-icon {
            position: absolute;
            right: 3%;
            cursor: pointer;
            color: #a5a5a5;
        }

        .delete-icon:hover {
            color: #ff6b6b;
            transition: 0.3s;
        }

        /* News Container Styling */
        /* News Container Styling */
        .news-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start; /* Align items to the top */
            gap: 20px;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .news-item {
            background-color: #063048;
            color: white;
            text-align: center;
            border-radius: 10px;
            padding: 15px;
            width: 300px;
            display: flex;
            flex-direction: column;
            justify-content: space-between; /* Distribute space between image and title */
            min-height: 350px; /* Ensure consistent height for each item */
        }

        .news-item img {
            width: 100%;
            height: auto;
            border-radius: 5px;
        }

        .news-item h3 {
            margin-top: 10px;
            font-size: 1.5rem;
            min-height: 50px; /* Ensure minimum height for titles */
            font-family: Montserrat, sans-serif;
            font-weight: 600;
        }

        /* Floating Button Styling */
        .floating-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: red;
            color: white;
            padding: 15px;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            font-size: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .floating-btn:hover {
            background-color: maroon;
            transition: background-color 0.3s ease;
            color: white; /* Keep the plus symbol white */
            text-decoration: none; /* Remove the underline */
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .search-bar {
                width: 90%;
            }

            .news-item {
                width: 90%;
            }
        }

        /* Link Styling */
        a {
            color: white;
            font-family: Montserrat;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
        }


        .detail-berita {
            font-family: "Montserrat", sans-serif;
            font-size: 0.75rem;
            color: #fff;
            max-width: 900px;
            line-height: 1.6;
            text-align: justify;
            margin-bottom: 10px;
        }

        .berita-container img {
            border-radius: 3%;
            width: 100%;
            height: 40%;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .berita-container h4 {
            font-family: "Montserrat", sans-serif;
            font-size: 2.5rem;
            font-weight: 600;
            color: #fff;
            margin-bottom: 20px;
            margin-top: 20px;
        }

        .berita-container h3 {
            font-family: "Montserrat", sans-serif;
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        .berita-container p {
            font-family: "Montserrat", sans-serif;
            font-size: 1rem;
            color: #fff;
            max-width: 900px;
            line-height: 1.6;
            text-align: justify;
        }

        img.img-fluid{
            max-width: 400px;
            max-height:300px;
        }
    </style>

</body>
</html>
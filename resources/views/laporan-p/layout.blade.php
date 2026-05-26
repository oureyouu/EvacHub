<!DOCTYPE html>
<html>
<head>
    <title>Laporan Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

</head>
<body>
@include('navbar-petugas')
      
<div class="laporan-container">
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
        .laporan-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            font-family:Montserrat;
            background-color: #063048; /* Background gelap semi-transparan */
            padding: 20px;
            border-radius: 10px;
            max-width: 1000px; /* Batas maksimal lebar */
            width: 80%;
            margin: 30px auto 20px auto; /* Untuk memusatkan container jika lebih kecil dari 1000px */
        }

        .laporan-header {
            font-family: Montserrat;
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
            background-color: #063048;
        }
         /*index styling*/
        .card-laporan{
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

        .laporan-body {
            margin-top: 20px;
        }

        .form-label {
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
            font-family: "Montserrat", sans-serif;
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

        /* Specific Preview Laporan Page Styling */
        .laporan-table {
            padding: 20px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }

        .laporan-item {
            border-collapse: collapse;
            width: 100%;
            margin: auto; /* Centering the table */
        }

        .laporan-item th, .laporan-item td {
            font-size: 14px;
            padding: 12px 15px; /* Adjusted padding for better spacing */
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .laporan-item th {
            background-color: #063048;
            color: white;
        }

        .laporan-item td {
            background-color: white;
        }

        .laporan-item tr:hover {
            background-color: #f2f2f2;
        }

        /* Responsive Styling */
        @media (max-width: 768px) {
            .laporan-item {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }


        }
</style>
</body>

</html>

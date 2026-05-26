@include('navbar-masyarakat')

<!DOCTYPE html>
<html lang="en">



<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>




    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap');

        body, html {
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: #feeed4; /* Soft yellow background */
            font-family: 'Montserrat', sans-serif; 
        }

        a {
            text-decoration: none;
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
            text-decoration: none;
        }

        .logo {
            font-size: 25px;
            color: #c0131e;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .logo:hover{
            text-decoration: none;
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

        .navbar a{
            text-decoration: none;
        }

        .navbar li{
            display: inline-block;
            padding: 0px 20px;
        }

        .navbar li a{
            font-weight: 600;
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

        .container {
            max-width: 800px; /* Limit the width of the container */
            margin: auto;
            background: white; /* Background for the container */
            padding: 20px;
            border-radius: 20px; /* Rounded corners */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Light shadow for depth */
        }

        h1, h2 {
            text-align: center; /* Center align headings */
            color: #063048; /* Color for headings */
            font-weight: bold;
            font-size: 35px;
        }

        .form-group {
            margin-bottom: 15px; /* Spacing between form groups */
        }

        label {
            font-weight: bold; /* Make labels bold */
        }

        input[type="text"] {
            padding: 10px; /* Padding for text input */
            border: 1px solid #063048; /* Border color */
            border-radius: 5px; /* Rounded corners for input */
            width: 100%; /* Full width for input */
            box-sizing: border-box; /* Include padding and border in the element's total width */
        }

        .btn {
            background-color: #063048; /* Button background color */
            color: white; /* Button text color */
            border: none; /* Remove border */
            border-radius: 5px; /* Rounded corners for button */
            padding: 10px 15px; /* Padding for button */
            cursor: pointer; /* Pointer cursor on hover */
            width: 100%; /* Full width for button */
            transition: background-color 0.3s; /* Transition for hover effect */
        }

        .btn:hover {
            color: white;
            text-decoration: none;
            opacity: 0.9;
            transition: 0.3s;
            transform: scale(1.02); /* Darker shade on hover */
        }

        .pengungsi-group {
            margin-bottom: 15px; /* Spacing between pengungsi groups */
        }

        .pengungsi-control {
            width: 100%; /* Full width for pengungsi input */
            border: 1px solid #ccc; /* Light gray border */
            border-radius: 5px; /* Rounded corners */
            padding: 10px; /* Padding for pengungsi input */
            background: #f9f9f9; /* Light background for input */
        }

        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgb(0,0,0); /* Fallback color */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto; /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 80%; /* Could be more or less, depending on screen size */
            text-align: center;
            position: relative;
        }

        .close {
            color: #aaa;
            position: absolute;
            right: 10px;
            top: 10px;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        /* Center the paragraph */
        .modal-content p {
            margin: 0; /* Remove default margin */
            padding: 10px; /* Add padding if desired */
        }
    </style>

<body>
    <div class="container mt-5">
        <h1>Cari Pengungsi</h1>
        
        <form method="GET" action="{{ route('caripengungsi') }}">
            <div class="form-group">
                <label for="nik">Masukkan NIK</label>
                <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan NIK Pengungsi" required>
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>


        @if($pengungsi !== null)
            <h2 class="mt-4">Hasil Pencarian:</h2>
            <div class="card">
                <div class="card-body">
                    <div class="pengungsi-group">
                        <label>ID Pengungsi</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->id_pengungsi }}">
                    </div>

                    <div class="pengungsi-group">
                        <label>Nama Pengungsi</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->nama_pengungsi }}">
                    </div>

                    <div class="pengungsi-group">
                        <label>NIK</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->nik_pengungsi }}">
                    </div>

                    <div class="pengungsi-group">
                        <label>Jenis Kelamin</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->jenis_kelamin_pengungsi }}">
                    </div>

                    <div class="pengungsi-group">
                        <label>Usia Pengungsi</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->usia_pengungsi }}">
                    </div>

                    <div class="pengungsi-group">
                        <label>Alamat Pengungsi</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->alamat_pengungsi }}">
                    </div>

                    <div class="pengungsi-group">
                        <label>Kondisi Kesehatan</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->kondisi_kesehatan_pengungsi }}">
                    </div>

                    <div class="pengungsi-group">
                        <label>Tanggal Mengungsi</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->tanggal_mengungsi }}">
                    </div>

                    <div class="pengungsi-group">
                        <label>Camp</label>
                        <input disabled type="text" class="pengungsi-control" value="{{ $pengungsi->camp_id_camp }}">
                    </div>
                </div>
            </div>
        @elseif($showNotFoundMessage) <!-- Use the new variable to check if the message should be shown -->
        @endif

        <div id="notFoundModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p>Tidak ada pengungsi ditemukan dengan NIK tersebut.</p>
        </div>
    </div>
    </div>


    <script>
        $(document).ready(function() {
            $('#nik').val('');
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Get the modal
            var modal = document.getElementById('notFoundModal');

            // Get the <span> element that closes the modal
            var span = document.getElementsByClassName('close')[0];

            // Show modal if there's a message
            @if($showNotFoundMessage)
                modal.style.display = 'block';
            @endif

            // When the user clicks on <span> (x), close the modal
            span.onclick = function() {
                modal.style.display = 'none';
            }

            // When the user clicks anywhere outside of the modal, close it
            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        });

    </script>
</body>
</html>

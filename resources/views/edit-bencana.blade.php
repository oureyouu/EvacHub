<!-- resources/views/bencana/edit-bencana.blade.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Edit Bencana</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap');

        body, html {
            min-height: 100%;
            margin: 0;
            padding: 0;
            background: #feeed4;
            background-size: cover;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-position: center;
        }

        .container {
            max-width: 800px;
            background-color: #063048;
            border-radius: 10px;
            overflow: hidden;
            padding: 20px;
            margin-top: 50px;
            margin-left: auto;
            margin-right: auto;
        }

        h1 {
            color: #c0131e;
            margin-top: 40px;
            margin-bottom: 20px;
            font-size: 40px;
            text-align: center;
            font-family: Montserrat;
        }

        .input-container {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 20px;
            width: 200%;
        }

        .input-container label {
            color: #fff;
            font-family: Montserrat;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .input-container input, 
        .input-container select, 
        .input-container textarea {
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            font-family: Montserrat;
        }

        .input-container input::placeholder, 
        .input-container textarea::placeholder {
            color: #999;
        }

        .diffsubmit-button-container {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;        
        }

        .diffsubmit-button {
            padding: 10px;
            background-color: #000;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-family: Montserrat;
            transition: 0.3s;
            margin-top: 20px;
        }

        .diffsubmit-button:hover {
            color: #c0131e;
            text-shadow: 0 0 25px white;
            transform: scale(1.1);
        }

        .error {
            color: red;
            margin-top: 15px;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-danger {
            color: #842029;
            background-color: #f8d7da;
            border-color: #f5c2c7;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
    </style>
</head>

<body>
    @include('navbar-admin')

    <div class="container">
        <h1>Edit Bencana</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('bencana.update', $bencana->id_bencana) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="input-container">
                <label for="nama_bencana">Nama Bencana</label>
                <input type="text" id="nama_bencana" name="nama_bencana" placeholder="Nama Bencana" value="{{ old('nama_bencana', $bencana->nama_bencana) }}" required>

                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" placeholder="Lokasi" value="{{ old('lokasi', $bencana->lokasi) }}" required>

                <label for="magnitudo">Magnitudo</label>
                <input type="number" id="magnitudo" name="magnitudo" placeholder="Magnitudo" step="0.1" value="{{ old('magnitudo', $bencana->magnitudo) }}" required>

                <label for="kedalaman">Kedalaman (m)</label>
                <input type="number" id="kedalaman" name="kedalaman" placeholder="Kedalaman (m)" value="{{ old('kedalaman', $bencana->kedalaman) }}" required>

                <label for="ketinggian">Ketinggian (m)</label>
                <input type="number" id="ketinggian" name="ketinggian" placeholder="Ketinggian (m)" value="{{ old('ketinggian', $bencana->ketinggian) }}" required>

                <label for="status">Status</label>
                <input type="text" id="status" name="status" placeholder="Status" value="{{ old('status', $bencana->status) }}" required>

                <label for="tanggal_terjadi">Tanggal Terjadi</label>
                <input type="date" id="tanggal_terjadi" name="tanggal_terjadi" value="{{ old('tanggal_terjadi', $bencana->tanggal_terjadi) }}" required>

                <label for="longitude">Longitude</label>
                <input type="text" id="longitude" name="longitude" placeholder="Longitude" value="{{ old('longitude', $bencana->longitude) }}" required>

                <label for="latitude">Latitude</label>
                <input type="text" id="latitude" name="latitude" placeholder="Latitude" value="{{ old('latitude', $bencana->latitude) }}" required>

                <div class="diffsubmit-button-container">
                    <button class="diffsubmit-button" type="submit">Update Bencana</button>
                </div>
            </div>
        </form>

        <!-- Pesan kesalahan -->
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</body>
</html>

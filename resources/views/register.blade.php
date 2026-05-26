<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Register Page</title>
</head>

<body>
    @include('navbar-masyarakat')
    <div class="container mt-5">
        <h2 class="register-heading">Register</h2>

        <!-- Display success and error messages -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Registration Form -->
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            <div class="input-container">
                <input type="text" name="nama_user" placeholder="Full Name" value="{{ old('nama_user') }}" required>
                <input type="email" name="email_user" placeholder="Email" value="{{ old('email_user') }}" required>
                <input type="text" name="nomortelepon_user" placeholder="Phone Number" value="{{ old('nomortelepon_user') }}" required>
                <input type="text" name="alamat_user" placeholder="Address" value="{{ old('alamat_user') }}" required>
                <input type="text" name="nik_user" placeholder="NIK" value="{{ old('nik_user') }}" required>
                <input type="date" name="tanggal_lahir_user" placeholder="Date of Birth" value="{{ old('tanggal_lahir_user') }}" required>
                <input type="password" name="password_user" placeholder="Password" required>
                <select name="jenis_kelamin_user" required>
                    <option value="">Select Gender</option>
                    <option value="Pria" {{ old('jenis_kelamin_user') == 'Pria' ? 'selected' : '' }}>Pria</option>
                    <option value="Wanita" {{ old('jenis_kelamin_user') == 'Wanita' ? 'selected' : '' }}>Wanita</option>
                </select>
            </div>

            <div class="register-button-container">
                <button class="register-button" type="submit">Register</button>
            </div>

            <div class="additional-links">
                Already have an account? <a href="/user/login">Login</a>
            </div>
        </form>
    </div>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');
        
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
            margin-bottom: 70px;
            font-size: 60px;
            text-align: center;
            font-family: Montserrat;
        }

        span {
            color: #fff;
        }

        .register-heading {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
            color: #fff;
            font-family: Montserrat;
        }

        .input-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 20px;
        }

        .input-container input, .input-container select {
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            font-family: Montserrat;
        }

        .input-container input::placeholder {
            color: #999;
        }

        .register-button-container {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 100%;
        }

        .register-button {
            padding: 10px;
            background-color: #000;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-family: Montserrat;
            transition: 0.3s;
        }

        .register-button:hover {
            color: #c0131e;
            text-shadow: 0 0 25px white;
            transform: scale(1.1);
        }

        .additional-links {
            margin-top: 10px;
            text-align: center;
            font-size: 14px;
            text-decoration: underline;
            font-family: Montserrat;
            color: #fff;
        }

        .additional-links a {
            text-decoration: none;
            color: #fff;
            font-weight: bold;
            margin-left: 5px;
            font-family: Montserrat;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-danger {
            color: #842029;
            background-color: #f8d7da;
            border-color: #f5c2c7;
        }
    </style>

</body>
</html>

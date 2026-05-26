<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Login Page</title>
</head>

<body>
    @include('navbar-masyarakat')
    <div class="container mt-5">
        <h1 class="text center"><span>Evac</span>Hub</h1>
        <h2 class="login-heading">Login</h2>

        <!-- Display success and error messages -->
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

        <!-- Login Form -->
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="input-container">
                <input type="email" name="email" id="email" placeholder="Email" value="{{ old('email') }}" required>
                <input type="password" name="password" id="password" placeholder="Password" required>
            </div>

            <div class="login-button-container">
                <button class="login-button" type="submit">Login</button>
            </div>

            <div class="additional-links">
                Don't Have an Account? <a href="/user/register">Sign Up</a>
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

        .login-heading {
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

        .input-container input {
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            font-family: Montserrat;
        }

        .input-container input::placeholder {
            color: #999;
        }

        .login-button-container {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 100%;
        }

        .login-button {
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

        .login-button:hover {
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

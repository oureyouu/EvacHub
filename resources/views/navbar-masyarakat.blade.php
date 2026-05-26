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
    <header class="header">
        <a href="#logo" class="logo"><span>Evac</span>Hub</a>

        <nav>
            <ul class="navbar">

                <li><a href="/maps">Maps</a></li>
                <li><a href="/berita-m">Informasi</a></li>
                <li><a href="/caripengungsi">Pencarian</a></li>
                <li><a href="/">Dashboard</a><li>
        </nav> 
        <a class="cta" href="/user/login"><button>Login</button></a>
    </header>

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
        width:100%;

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

</body>
</html>
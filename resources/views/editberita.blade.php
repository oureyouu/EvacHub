<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Edit berita</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    @include('navbar-petugas')
    <div class="editor-container">
        <div class="header-berita">
            <h1>Draft in User</h1>
            <button class="publish-btn">Publish</button>
        </div>

        <div class="editor-body">
            <input type="text" class="title-input" placeholder="Title">
            <textarea class="story-input" placeholder="Tell your story..."></textarea>
        </div>
    </div>

    <style>
        /* Import Google Font */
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

        .editor-container {
            background-color: white;
            width: 100%;
            max-width: 1000px;
            margin: 30px 0 0 135px;         
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            
        }

        .header-berita {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-berita h1 {
            font-size: 1.25rem;
            font-weight: 600;
            font-family: Montserrat;
        }

        .publish-btn {
            background-color: #00C897;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 8px 16px;
            font-size: 1rem;
            font-family: Montserrat;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .publish-btn:hover {
            background-color: #00A57C;
        }

        .editor-body {
            margin-top: 20px;
        }

        .title-input {
            width: 100%;
            font-size: 2.5rem;
            font-weight: 700;
            border: none;
            outline: none;
            margin-bottom: 10px;
        }

        .story-input {
            width: 100%;
            height: 300px;
            font-size: 1.2rem;
            border: none;
            outline: none;
            resize: none;
        }

        .title-input::placeholder,
        .story-input::placeholder {
            color: #999;
            font-style: italic;
            font-family: Montserrat;
        }

        .title-input:focus::placeholder,
        .story-input:focus::placeholder {
            color: transparent;
        }

        .title-input:focus,
        .story-input:focus {
            border-bottom: 2px solid #00C897;
        }
    </style>

</body>
</html>

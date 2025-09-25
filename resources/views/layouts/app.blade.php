<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

  html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #0000ff, #000000); /* Blue to black */
    background-repeat: no-repeat;
    background-attachment: fixed;
    display: flex;
    justify-content: center;
    align-items: center;
}




      

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        input, button {
            width: 100%;
            padding: 16px;
            font-size: 18px;
            border: none;
            border-radius: 6px;
        }

        input {
            background-color: #fff;
            color: #000;
        }

        input::placeholder {
            color: #555;
        }

        button {
            background-color: #ff0000;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>
   
</body>
</html>

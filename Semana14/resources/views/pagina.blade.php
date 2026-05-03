<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi nombre</title>
    <style>
        body {
            background: linear-gradient(135deg, #ffe4ec, #fbcfe8);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .contenedor {
            background-color: #fff0f6;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
            text-align: center;
            border: 2px solid #f472b6;
            transition: transform 0.3s ease;
        }

        .contenedor:hover {
            transform: scale(1.05);
        }

        h1 {
            color: #be185d;
            font-size: 34px;
            margin: 0;
        }

        h1 span {
            color: #ec4899;
        }
    </style>
</head>
<body>
     <div class="contenedor">
        <h1>🌸 Mi nombre es: <span>{{ $nombre }}</span> 🌸</h1>
    </div>
</body>
</html>
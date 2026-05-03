<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cereales</title>
    <style>
        body {
            background: linear-gradient(135deg, #ffe4ec, #f9c5d1);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #be185d;
            margin-bottom: 30px;
            font-size: 32px;
        }

        .card {
            background-color: #fff0f6;
            padding: 25px;
            width: 320px;
            margin: auto;
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(236, 72, 153, 0.3);
            text-align: center;
        }

        p {
            background-color: white;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            font-size: 18px;
            color: #9d174d;
            box-shadow: 0 2px 8px rgba(236, 72, 153, 0.2);
        }

        p strong {
            color: #be185d;
        }
    </style>
</head>
<body>

    <h1>🌸 Información del Cereal 🌸</h1>

    <div class="card">
        <p><strong>Id:</strong> {{ $cereal['id'] }}</p>
        <p><strong>Nombre:</strong> {{ $cereal['nombre'] }}</p>
        <p><strong>Precio:</strong> ${{ $cereal['precio'] }}</p>
    </div>

</body>
</html>
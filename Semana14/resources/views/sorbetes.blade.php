<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorbetes</title>
    <style>
        body {
            background: linear-gradient(135deg, #ffe4ec, #fbcfe8);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 30px;
        }

        h2 {
            text-align: center;
            color: #be185d;
            margin-bottom: 25px;
            font-size: 28px;
        }

        table {
            width: 65%;
            margin: auto;
            border-collapse: collapse;
            background-color: #fff0f6;
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background: linear-gradient(135deg, #ec4899, #f472b6);
            color: white;
            padding: 14px;
            font-size: 16px;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #f9a8d4;
            color: #9d174d;
        }

        tr:hover {
            background-color: #ffe4ec;
            transition: 0.3s;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <h2>🍓 Lista de Sorbetes 🍓</h2>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Precio ($)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sorbetes as $sorbete)
                <tr>
                    <td>{{ $sorbete['id'] }}</td>
                    <td>{{ $sorbete['nombre'] }}</td>
                    <td>{{ $sorbete['precio'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
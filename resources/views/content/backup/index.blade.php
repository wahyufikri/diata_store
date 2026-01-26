<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Backup Database</title>

    <style>
        body {
            background: #f4f6f8;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: #ffffff;
            width: 420px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card h2 {
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .card p {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .card p b {
            color: #000;
        }

        button {
            background: #3498db;
            color: #fff;
            border: none;
            padding: 12px 25px;
            font-size: 14px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .icon {
            font-size: 45px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="card">
        <div class="icon">💾</div>
        <h2>Backup Database</h2>

        <p>
            Aplikasi ini digunakan untuk melakukan
            <b>backup</b> seluruh data pada database
            <b>"{{ config('database.connections.mysql.database') }}"</b>.
        </p>

        <form action="{{ route('backup.process') }}" method="POST">
            @csrf
            <button type="submit">Proses Backup</button>
        </form>
    </div>

</body>
</html>

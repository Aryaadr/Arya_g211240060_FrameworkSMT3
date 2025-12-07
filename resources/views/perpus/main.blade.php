<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Perpustakaan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            padding: 30px;
        }

        h2 {
            color: #333;
            background: #ffffff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            width: fit-content;
            margin-bottom: 20px;
        }

        b {
            font-size: 18px;
            color: #444;
        }

        ol {
            margin-top: 10px;
            padding-left: 20px;
        }

        ol li {
            margin-bottom: 10px;
            font-size: 16px;
        }

        a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        a:hover {
            color: #0056b3;
        }

        ol li a {
            padding: 5px;
            transition: 0.2s;
        }

        ol li a:hover {
            padding-left: 10px;
        }

        body > a:last-child {
            display: inline-block;
            margin-top: 20px;
            background: #dc3545;
            color: white !important;
            padding: 8px 15px;
            border-radius: 6px;
            font-weight: bold;
        }

        body > a:last-child:hover {
            background: #b52a37;
        }
    </style>

</head>
<body>
    <h2>Aplikasi Perpustakaan FTIK USM</h2>
    <b>Pilihan menu:</b>
    <ol>
        <li><a href="{{ url('buku') }}">Kelola data buku</a></li>
        <li><a href="{{ url('anggota') }}">Kelola data anggota</a></li>
        <li><a href="{{ url('pinjam') }}">Kelola Transaksi pinjam</a></li>
    </ol>
    <a href="{{ url('logout') }}">Logout</a>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>tambah buku</title>

   <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        a {
            text-decoration: none;
            color: #007bff;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Tombol Tambah */
        .btn-add {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 14px;
            background: #28a745;
            color: white;
            border-radius: 5px;
        }

        .btn-add:hover {
            background: #218838;
        }

        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 6px rgba(0,0,0,0.1);
        }

        table th {
            background: #343a40;
            color: white;
            padding: 10px;
            text-align: left;
        }

        table td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background: #f1f1f1;
        }

        /* Pagination */
        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .pagination li {
            list-style: none;
        }

        .pagination a,
        .pagination span {
            padding: 6px 12px;
            border: 1px solid #007bff;
            border-radius: 4px;
            color: #007bff;
            text-decoration: none;
        }

        .pagination .active span {
            background: #007bff;
            color: white;
            border-color: #0056b3;
        }

        /* Link kembali */
        .back-link {
            display: inline-block;
            margin-top: 15px;
        }
    </style>

</head>
<body>

    <a href="{{ url('buku/add') }}">Tambah Buku</a><br/><br/>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>

        @php $no = 0; @endphp

        @foreach($query as $row)
        @php $no++; @endphp

        <tr>
            <td>{{ $no }}</td>
            <td>{{ $row['Judul'] }}</td>
            <td>{{ $row['Pengarang'] }}</td>
            <td>{{ $opt_kategori[$row['Kategori']] }}</td>
            <td>
                <a href="{{ url('buku/edit/'.$row['ID_Buku']) }}">edit</a>
                <a href="{{ url('buku/delete/'.$row['ID_Buku']) }}" onclick="return confirm('Yakin?')">delete</a>
            </td>
        </tr>

        @endforeach
    </table>

    <a class="back-btn" href="{{ url('/perpus') }}">⬅️ Kembali ke Beranda</a>

    <p>{{ $query->links('vendor.pagination.mypage') }}</p>

</body>
</html>

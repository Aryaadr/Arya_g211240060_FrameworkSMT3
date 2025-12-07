<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Anggota</title>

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

    <h2>Data Anggota</h2>

    <a href="{{ url('anggota/add') }}" class="btn-add">+ Tambah Anggota</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nim</th>
            <th>Nama</th>
            <th>Progdi</th>
            <th>Aksi</th>
        </tr>

        @php $no = ($query->currentPage() - 1) * $query->perPage(); @endphp

        @foreach($query as $row)
        @php $no++; @endphp
        <tr>
            <td>{{ $no }}</td>
            <td>{{ $row['nim'] }}</td>
            <td>{{ $row['nama'] }}</td>
            <td>{{ $opt_progdi[$row['progdi']] }}</td>
            <td>
                <a href="{{ url('anggota/edit/'.$row['id_anggota']) }}">Edit</a> |
                <a href="{{ url('anggota/delete/'.$row['id_anggota']) }}"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        @endforeach
    </table>

    {{-- pagination tampil horizontal --}}
    <div class="pagination">
        {!! $query->links('vendor.pagination.mypage') !!}
    </div>

    <a href="{{ url('/perpus') }}" class="back-link">⬅️ Kembali ke Beranda</a>

</body>
</html>

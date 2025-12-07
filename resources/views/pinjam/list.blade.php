<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman Buku</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        /* Tombol Tambah */
        .btn-add {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 14px;
            background: #28a745;
            color: white;
            border-radius: 5px;
            text-decoration: none;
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
            margin-bottom: 15px;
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
            margin-top: 15px;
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

<h2>Data Peminjaman Buku</h2>

<a href="{{ url('pinjam/add') }}" class="btn-add">+ Tambah Peminjaman Baru</a>

<table>
    <tr>
        <th>ID Pinjam</th>
        <th>Nama Anggota</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $p)
    <tr>
        <td>{{ $p->id_pinjam }}</td>
        <td>{{ $p->nama_anggota ?? '-' }}</td>
        <td>{{ $p->judul_buku ?? '-' }}</td>
        <td>{{ $p->tgl_pinjam }}</td>
        <td>{{ $p->tgl_kembali }}</td>
        <td>
            <a href="{{ url('pinjam/edit/'.$p->id_pinjam) }}">Edit</a> |
            <a href="{{ url('pinjam/delete/'.$p->id_pinjam) }}" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
        </td>
    </tr>
    @endforeach
</table>

<div class="pagination">
    {!! $data->links('vendor.pagination.mypage') !!}
</div>

<a href="{{ url('perpus') }}" class="back-link">← Kembali ke Menu Utama</a>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman Buku</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        padding: 20px;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    form {
        background: white;
        padding: 20px;
        width: 400px;
        margin: 0 auto;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    select, input[type="date"] {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    button, input[type="submit"], a {
        display: inline-block;
        padding: 10px 15px;
        margin-right: 5px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
    }

    button, input[type="submit"] {
        background: #28a745;
        color: white;
        border: none;
        cursor: pointer;
    }

    button:hover, input[type="submit"]:hover {
        background: #218838;
    }

    a {
        background: #dc3545;
        color: white;
    }

    a:hover {
        background: #c82333;
    }

    ul {
        color: red;
        margin-bottom: 20px;
    }

     /* Sembunyikan blok duplikat yang muncul setelah form */
    body > label,
    body > label + input[type="date"],
    body > label + input[type="date"] + br + br,
    body > label:nth-of-type(2),
    body > label:nth-of-type(2) + input[type="date"],
    input[value="Simpan Perubahan"],
    a[href="{{ url('pinjam') }}"]:last-of-type {
        display: none !important;
    }

</style>

<body>
    <h2>Edit Data Pinjam</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

  <form action="{{ url('pinjam/update/'.$pinjam->id_pinjam) }}" method="post">
    @csrf
    <select name="id_anggota" required>
        <option value="">-- Pilih anggota --</option>
        @foreach($anggota as $a)
            <option value="{{ $a->id_anggota }}" {{ $a->id_anggota == $pinjam->id_anggota ? 'selected' : '' }}>
                {{ $a->nama }}
            </option>
        @endforeach
    </select>

    <select name="id_buku" required>
        <option value="">-- Pilih buku --</option>
        @foreach($buku as $b)
            <option value="{{ $b->ID_Buku }}" {{ $b->ID_Buku == $pinjam->id_buku ? 'selected' : '' }}>
                {{ $b->Judul }}
            </option>
        @endforeach
    </select>

    <input type="date" name="tgl_pinjam" value="{{ $pinjam->tgl_pinjam }}" required>
    <input type="date" name="tgl_kembali" value="{{ $pinjam->tgl_kembali }}" required>

    <button type="submit">Simpan</button>
    <a href="{{ url('pinjam') }}">Batal</a>
</form>

        </select>

        <br><br>

        <label>Tanggal Pinjam :</label>
        <input type="date" name="tgl_pinjam" value="{{ $pinjam->tgl_pinjam }}">

        <br><br>

        <label>Tanggal Kembali :</label>
        <input type="date" name="tgl_kembali" value="{{ $pinjam->tgl_kembali }}">

        <br><br>

        <input type="submit" value="Simpan Perubahan">
        <a href="{{ url('pinjam') }}">Kembali</a>
    </form>
</body>
</html>

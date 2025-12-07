<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pinjam Buku</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #1f1f1f;
        color: #eaeaea;
        padding: 20px;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #ffffff;
    }

    form {
        background: #2b2b2b;
        padding: 20px;
        width: 400px;
        margin: 0 auto;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    select,
    input[type="date"],
    input[type="text"] {
        width: 100%;
        padding: 10px;
        background: #3a3a3a;
        color: #fff;
        border: 1px solid #555;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    select:focus,
    input[type="date"]:focus {
        border-color: #4CAF50;
        outline: none;
    }

    input[type="submit"],
    input[type="reset"] {
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: bold;
        margin-right: 10px;
        color: white;
    }

    input[type="submit"] {
        background: #28a745;
    }

    input[type="submit"]:hover {
        background: #218838;
    }

    input[type="reset"] {
        background: #dc3545;
    }

    input[type="reset"]:hover {
        background: #c82333;
    }

    a {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        background: #007bff;
        color: white;
        padding: 10px 15px;
        border-radius: 6px;
        font-weight: bold;
    }

    a:hover {
        background: #0069d9;
    }

    ul {
        color: #ff6b6b;
        list-style: none;
        text-align: center;
    }
</style>

<body>
    <h2>Form Pinjam Buku</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('pinjam/save') }}" method="post" accept-charset="utf-8">
        @csrf

        <label>Anggota :</label>
        <select name="id_anggota">
            <option value="">Pilih Anggota</option>
            @foreach($optanggota as $key => $value)
                @if(old('id_anggota') == $key)
                    <option value="{{ $key }}" selected>{{ $value }}</option>
                @else
                    <option value="{{ $key }}">{{ $value }}</option>
                @endif
            @endforeach
        </select>

        <br/><br/>

        <label>Buku :</label>
        <select name="id_buku">
            <option value="">Pilih Buku</option>
            @foreach($optbuku as $key => $value)
                @if(old('id_buku') == $key)
                    <option value="{{ $key }}" selected>{{ $value }}</option>
                @else
                    <option value="{{ $key }}">{{ $value }}</option>
                @endif
            @endforeach
        </select>

        <br/><br/>

        <label>Tgl. Pinjam :</label>
        <input type="date" name="tgl_pinjam" value="{{ old('tgl_pinjam') }}">

        <br/><br/>

        <label>Tgl. Kembali :</label>
        <input type="date" name="tgl_kembali" value="{{ old('tgl_kembali') }}">

        <br/><br/>

        <input type="submit" name="btn_simpan" value="Simpan">
        <input type="reset" name="btn_batal" value="Batal">
    </form>

    <br/>
    <a href="{{ url('pinjam') }}">Kembali</a>
</body>
</html>

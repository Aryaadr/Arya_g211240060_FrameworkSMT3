<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Anggota</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef1f5;
        padding: 20px;
    }

    form {
        background: #ffffff;
        padding: 20px;
        max-width: 450px;
        margin: auto;
        border-radius: 10px;
        box-shadow: 0px 0px 8px rgba(0,0,0,0.1);
    }

    input[type="text"], select {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border-radius: 6px;
        border: 1px solid #bbb;
        font-size: 14px;
    }

    input[type="submit"] {
        background: #007bff;
        color: white;
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        margin-top: 10px;
    }

    input[type="submit"]:hover {
        background: #0056b3;
    }

    /* Error list */
    div ul {
        background: #ffdddd;
        border-left: 4px solid #e63946;
        padding: 10px;
        max-width: 450px;
        margin: 10px auto;
        border-radius: 6px;
    }

    div ul li {
        color: #b00020;
        margin-left: 15px;
    }

    a {
        display: inline-block;
        margin-top: 10px;
        margin-left: 10px;
        text-decoration: none;
        color: #333;
    }

    a:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>

@if ($errors->any())
    <div>
        <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif

<form action="{{ url('anggota/save') }}" method="post" accept-charset="utf-8">
@csrf
    <input type="hidden" name="id" value=""/>
    <input type="hidden" name="is_update" value="{{ $is_update }}"/>

    nim: 
    <input type="text" name="nim" value="{{ old('nim') }}" size='50' maxlength='150'/>
    <br/><br/>

    nama : 
    <input type="text" name="nama" value="{{ old('nama') }}" size='50' maxlength='150'/>
    <br/><br/>

    progdi : 
    <select name="progdi">
        @foreach ($opt_progdi as $key => $value)
            @if (old('progdi') == $key)
            <option value="{{ $key }}" selected>{{ $value }}</option>
            @else
            <option value="{{ $key }}">{{ $value }}</option>
            @endif
        @endforeach
    </select>

    <br/><br/>
    <input type="submit" name="btn_simpan" value="Simpan"/>
</form>

<br/>
<a href="{{ url('anggota') }}">kembali</a>

</body>
</html>

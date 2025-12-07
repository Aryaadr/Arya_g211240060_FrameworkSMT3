<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Buku</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f2f5;
        padding: 20px;
    }

    form {
        background: #ffffff;
        padding: 20px;
        max-width: 500px;
        margin: auto;
        border-radius: 10px;
        box-shadow: 0px 0px 8px rgba(0,0,0,0.1);
    }

    input[type="text"],
    select {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: 1px solid #bbb;
        border-radius: 6px;
        font-size: 14px;
    }

    input[type="submit"] {
        background: #007bff;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
    }

    input[type="submit"]:hover {
        background: #0056b3;
    }

    form input[type="hidden"] {
        display: none;
    }
</style>

</head>
<body>

<form action="{{ url('buku/save') }}" method="post" accept-charset="utf-8">
@csrf
    <input type="hidden" name="id" value="{{ $query->ID_Buku }}"/>
    <input type="hidden" name="is_update" value="{{ $is_update }}"/>

    judul: 
    <input type="text" name="Judul" value="" size='50' maxlength='150'/>
    <br/><br/>

    Pengarang : 
    <input type="text" name="Pengarang" value="" size='50' maxlength='150'/>
    <br/><br/>

    kategori : 
    <select name="Kategori">
        @foreach ($opt_kategori as $key => $value)
            @if ($query->Kategori==$key)
            <option value="{{ $key }}" selected>{{ $value }}</option>
            @else
            <option value="{{ $key }}">{{ $value }}</option>
            @endif
        @endforeach
    </select>

    <br/><br/>
    <input type="submit" name="btn_simpan" value="Simpan">
</form>

</body>
</html>

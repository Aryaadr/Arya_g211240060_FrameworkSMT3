<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Anggota</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f2f4f8;
        padding: 20px;
    }

    form {
        background: white;
        padding: 20px;
        max-width: 450px;
        margin: auto;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    input[type="text"], select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    input[type="submit"] {
        background: #007bff;
        border: none;
        padding: 10px 20px;
        margin-top: 10px;
        color: white;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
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

<form action="{{ url('anggota/save') }}" method="post" accept-charset="utf-8">
@csrf
    <input type="hidden" name="id_anggota" value="{{ $query->id_anggota }}"/>
    <input type="hidden" name="is_update" value="{{ $is_update }}"/>
    
    nim:
    <input type="text" name="nim" value="{{ $query->nim }}" size='50' maxlength='150'/>
    <br/><br/>

    nama:
    <input type="text" name="nama" value="{{ $query->nama }}" size='50' maxlength='150'/>
    <br/><br/>

    progdi : 
    <select name="progdi">
        @foreach ($opt_progdi as $key => $value)
            @if ($query->progdi==$key)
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

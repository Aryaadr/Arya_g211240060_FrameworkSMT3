<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aplikasi perpustakaan</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f3f7;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column; /* Supaya h1 di atas form */
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    h1 {
        margin-bottom: 15px;
        color: #333;
    }

    form {
        background: white;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        width: 300px;
    }

    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
        color: #555;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    input[type="submit"] {
        width: 100%;
        padding: 10px;
        margin-top: 15px;
        background: #007bff;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background: #0056b3;
    }

    p {
        text-align: center;
        font-size: 14px;
    }
</style>


<body>
    <h1>Silahkan Login</h1>
    <form action="{{ route('login') }}" method="post">
        @csrf
        <label for="username">Username:</label>
        <input type="text" name="username" value="" size="20"  />
        <br/><label for="password">Password:</label>
        <input type="password" name="password" value="" size="20"  />
        <br/><input type="submit" name="btn_simpan" value="Login"  />
    </form>
      @if ($errors->has('loginError'))
        <p style="color:red;">{{ $errors->first('loginError') }}</p>
    @endif
    
</body>
</html>
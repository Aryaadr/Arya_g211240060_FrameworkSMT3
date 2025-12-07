<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Info Mahasiswa</title>
</head>
<body>
    <h1>Saya adalah mahasiswa Program studi:
        <?php 
    if($prodi =="TI")
        echo "teknik informatika";
    elseif ($prodi == "SI") 
        echo "sistem informasi";
    elseif($prodi == "IK")
        echo "Ilmu komunikasi";
    else
        echo "tidak ada prodi trsebut di FTIK";
        ?>
    
        
    </h1>
</body>
</html>
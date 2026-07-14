<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form input profil</title>
    <style>*{
            margin: 0;
            padding: 0;
        }
        body{
            display: flex;
            justify-content: center;
            margin: 50px;
            background-color: whitesmoke;
        }
        .container{
            display: flex;
            flex-direction: column;
            margin: 5px;
        }
        form{
            flex-direction: column;
            border: 2px solid orange;
            padding: 10px;
            display: flex;
            background-color: white;
        }
        h3{
            text-align: center;
            margin: 10px;
        }
        form input{
            width: 100%;
        }
        button a{
            text-decoration: none;
            color: white;
        }
        .btn-success{
            background-color: green;
            color: white;
        }
        .btn-primary{
            background-color: blue;
        }</style>
</head>
<body>
    <form action="" method="POST">
        <h3>INPUT PROFIL</h3>
        <br>
        <label for="judul_profil">Judul</label>
        <input type="text" id="judul_profil" name="judul_profil" Required>
        <br>
        <label for="isi_profil">Isi</label>
        <textarea name="isi_profil" id="isi_profil" cols="30" rows="1" Required></textarea>
        <br>
        <button type="submit" class="btn btn-success" name="tambah">Tambah</button>
        <button type="button" class="btn btn-primary" name="kembali"><a href="profil.php"> Kembali </a></button>
    </form>

    <?php 
    if(isset($_POST['tambah'])){
    $judul = $_POST['judul_profil'];
    $isi = $_POST['isi_profil'];

    $insert = mysqli_query($host, "INSERT INTO tb_profil VALUES (NULL, '$judul', '$isi')");

    if($insert){
        header("location: profil.php");
    }
    else {
        echo "Maaf, terjadi kesalahan saat mencoba menyimpan data ke database";
    }
    }
    ?>
</body>
</html>
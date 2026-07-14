<?php 

include '../koneksi.php';
?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags --> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <title>Form Tambah Foto</title>
    <style>
        
        *{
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
        .form-group{
            margin: 20px;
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
        }
    </style>
</head>
<body>
    <!-- Form Registrasi -->
    <div class="container">
    <h3>SILAHKAN TAMBAH FOTO</h3>
    <div>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="judul">Judul</label>
            <input type="text" class="form-control" id="judul" name="judul_foto" required>
        </div>

        <div class="form-group">
            <label for="isi">Isi</label>
            <input type="text" id="isi" name="isi_foto" required> 
        </div>
        <div class="form-group">
            <label for="gambar">Foto</label>
            <input type="file" class="form-control-file border" id="gambar" name="gambar" required>
        </div><br>
        <button type="submit" class="btn btn-success" name="tambah">Tambah</button>
        <button type="button" class="btn btn-primary" name="kembali"><a href="foto.php">Kembali</a></button>
        

    </form>

    <?php 
    if(isset($_POST['tambah'])){
    $judul_foto = $_POST['judul_foto'];
    $isi_foto = $_POST['isi_foto'];
    $ukuran_file = $_POST['gambar']['size'];
    $nama_file = $_FILES['gambar']['name'];
    $source = $_FILES['gambar']['tmp_name'];
    $folder = '../upload/';

    if($ukuran_file <= 1000000){
    move_uploaded_file($source, $folder.$nama_file);
    $insert = mysqli_query($host, "INSERT INTO tb_foto VALUES (NULL, '$judul_foto', '$isi_foto', '$nama_file')");

    if($insert){
        header("location: foto.php");
    }
    }else {
        echo "Maaf, terjadi kesalahan saat mencoba menyimpan data ke database";
    }
    }

    ?>

    </div>
    </div>
    <!-- Akhir Form Registrasi -->




</body>
</html>
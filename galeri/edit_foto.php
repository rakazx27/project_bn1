<?php 

include('../koneksi.php');

$id_foto = $_GET['id_foto'];

$ambil = mysqli_query($host, "SELECT * FROM tb_foto WHERE id_foto='$id_foto'");
$result = mysqli_fetch_all($ambil, MYSQLI_ASSOC);

?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags --> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <title>Form Edit Foto</title>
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
    <h3>SILAHKAN EDIT FOTO</h3>
    <div>
    <form method="POST" action="aksi_edit_foto.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="judul_foto">Judul</label>
            <input type="hidden" name="id_foto" value="<?php echo $result[0]['id_foto'] ?>">
            <input type="text" id="judul_foto" name="judul_foto" value="<?php echo $result[0]['judul_foto'] ?>">
        </div>
        <div class="form-group">
            <label for="isi_foto">Isi</label>
            <input type="text" class="form-check-input" name="isi_foto" value="<?php echo $result[0]['isi_foto'] ?>"> 
        </div>
        <div class="form-group">
            <label for="gambar">Foto</label>
            <input type="file" id="gambar" name="gambar">
        </div><br>
        <button type="submit" class="btn btn-success" name="tambah">Edit</button>
        <button type="button" class="btn btn-primary" name="kembali"><a href="foto.php">Kembali</a></button>
    </form>
    </div>
    </div>
    <!-- Akhir Form Registrasi -->




</body>
</html>
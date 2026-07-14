<?php 

include('koneksi.php');

$id_admin = $_GET['id_admin'];

$ambil = mysqli_query($host, "SELECT * FROM tb_admin WHERE id_admin='$id_admin'");
$result = mysqli_fetch_all($ambil, MYSQLI_ASSOC);

?>

<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags --> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="style_pdl.css">
    <title>Form Edit Admin</title>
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
    <h3>SILAHKAN EDIT ARTIKEL</h3>
    <div>
    <form method="POST" action="aksi_edit.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="judul_admin">Judul</label>
            <input type="hidden" name="id_admin" value="<?php echo $result[0]['id_admin'] ?>">
            <input type="text" id="judul_admin" name="judul_admin" value="<?php echo $result[0]['judul_admin'] ?>">
        </div>
        <div class="form-group">
            <label for="isi_admin">Isi</label>
            <input type="text" name="isi_admin" value="<?php echo $result[0]['isi_admin'] ?>"> 
        </div>
        <div class="form-group">
            <label for="gambar">Foto</label>
            <input type="file" id="gambar" name="gambar" >
        </div><br>
        <button type="submit" class="btn btn-success" name="tambah">Edit</button>
        <button type="button" class="btn btn-primary" name="kembali"><a href="admin.php">Kembali</a></button>
    </form>
    </div>
    </div>
    <!-- Akhir Form Registrasi -->




</body>
</html>
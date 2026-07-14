<?php 

include('../koneksi.php');

$id_foto = $_POST['id_foto'];
$judul_foto = $_POST['judul_foto'];
$isi_foto = $_POST['isi_foto'];
$nama_file = $_FILES['gambar']['name'];
$source = $_FILES['gambar']['tmp_name'];
$folder = '../upload/';

move_uploaded_file($source, $folder.$nama_file);
$edit = mysqli_query($host, "UPDATE tb_foto SET judul_foto='$judul_foto', isi_foto='$isi_foto', gambar='$nama_file' WHERE id_foto='$id_foto' ");

if($edit)
	header('location: foto.php');
else
	echo "Edit Admin Gagal";

?>
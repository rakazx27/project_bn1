<?php 

include('koneksi.php');

$id_admin = $_POST['id_admin'];
$judul_admin = $_POST['judul_admin'];
$isi_admin = $_POST['isi_admin'];
$nama_file = $_FILES['gambar']['name'];
$source = $_FILES['gambar']['tmp_name'];
$folder = './upload/';

move_uploaded_file($source, $folder.$nama_file);
$edit = mysqli_query($host, "UPDATE tb_admin SET judul_admin='$judul_admin', isi_admin='$isi_admin', gambar='$nama_file' WHERE id_admin='$id_admin' ");

if($edit)
	header('location: admin.php');
else
	echo "Edit Admin Gagal";


?>
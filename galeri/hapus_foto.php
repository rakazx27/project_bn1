<?php 

include('../koneksi.php');

$id_foto = $_GET['id_foto'];

$hapus= mysqli_query($host, "DELETE FROM tb_foto WHERE id_foto='$id_foto'");

if($hapus)
	header('location: foto.php');
else
	echo "Hapus data gagal";

?>
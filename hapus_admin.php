<?php 

include('koneksi.php');

$id_admin = $_GET['id_admin'];

$hapus= mysqli_query($host, "DELETE FROM tb_admin WHERE id_admin='$id_admin'");

if($hapus)
	header('location: admin.php');
else
	echo "Hapus data gagal";

?>
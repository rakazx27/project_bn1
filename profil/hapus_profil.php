<?php 

include('../koneksi.php');

$id_profil = $_GET['id_profil'];

$hapus= mysqli_query($host, "DELETE FROM tb_profil WHERE id_profil='$id_profil'");

if($hapus)
	header('location: profil.php');
else
	echo "Hapus data gagal";

?>
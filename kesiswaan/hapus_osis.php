<?php 

include('../koneksi.php');

$id_osis = $_GET['id_osis'];

$hapus= mysqli_query($host, "DELETE FROM tb_osis WHERE id_osis='$id_osis'");

if($hapus)
	header('location: osis.php');
else
	echo "Hapus data gagal";

?>
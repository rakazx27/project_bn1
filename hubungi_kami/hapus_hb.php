<?php 

include('../koneksi.php');

$id_pesan = $_GET['id_pesan'];

$hapus= mysqli_query($host, "DELETE FROM tb_layanan WHERE id_pesan='$id_pesan'");

if($hapus)
	header('location: hubungi_kami.php');
else
	echo "Hapus data gagal";

?>
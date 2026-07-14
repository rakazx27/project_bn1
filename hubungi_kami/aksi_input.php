<?php 
include '../koneksi.php';
    if(isset($_POST['tambah'])){
    $id_pesan = $_POST['id_pesan'];
    $nama_pesan = $_POST['nama_pesan'];
    $email_pesan = $_POST['email_pesan'];
    $pesan_pengirim = $_POST['pesan_pengirim'];

    $insert = mysqli_query($host, "INSERT INTO tb_layanan VALUES (NULL, '$nama_pesan', '$email_pesan', '$pesan_pengirim')");

    if($insert){
        header("location: ../admin.php");
    }
    else {
        echo "Maaf, terjadi kesalahan saat mencoba menyimpan data ke database";
    }
}

?>
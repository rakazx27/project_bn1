<?php
if (isset($_SESSION['login_user'])) {
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>halaman Login SMK BUDINIAH</title>
	<link rel="stylesheet" href="fontawesome-free/css/all.css">
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div class="container">
		<form method="post" name="">
			<div class="title">
				<h1 class="text-center">silahkan login</h1>
				<hr>
			</div>
			<div class="input-form">
				<center><label>Username:</label></center>
				<span class="input-form-group"><i class="fas fa-user"></i></span>
				<center><input type="text" name="username" placeholder="Masukkan Username Anda" class="input-field" required></center>
			</div>
			<div class="input-form">
				<center><label>Password:</label></center>
				<span class="input-form-group"><i class="fa fa-lock"></i></span>
				<center><input type="password" name="password" placeholder="Masukkan Password Anda" class="input-field" required></center>
			</div>
			<div class="button-form">
			<input type="submit" name="submit" value="LOGIN" class="button">

		</form>
	</div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    include("koneksi.php");

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($host, "SELECT username FROM tb_user WHERE username='$username' and password='$password'");
    $row = mysqli_fetch_array($query);

    $username = $row['username'];
    if ($row['username'] == $username) {
    	session_start();
    $_SESSION['username'] = $username;

    	header("location: admin.php");
    } else {
        echo "<script type='text/javascript'>alert('Username atau Password Salah!')</script>";
    }
}
?>


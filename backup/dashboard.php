<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK BUDINIAH 2 CITEUREUP</title>
    <link rel="stylesheet" href="css/all.css">
    <link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
    <style>
        *{
            padding: 0;
            margin: 0;
            font-family: sans-serif;
        }

        /* top */
        .top-header{
            display: flex;
            background-color: #9d14d0 ;
            padding: 35px 35px;
            color: black;
            flex-wrap: wrap;
            opacity: 10;
        }
        .top-header img {
            height: 70px;
            width: 70px;
            padding-top: 10px;
        }
        ul {
            margin-top: 20px;
        }
        ul.email{
            margin-left: 25px;
            margin-right: 0;
        }
        ul.hp{
            margin-left: 0;
        }
        li{
            list-style: none;
            margin: 5px 30px;
        }
        li h5{
            font-size: 20px;
            color: orange;
        }
        .email{
            font-size: 15px;
        }
        .login_admin{
            margin-left: 30px;
        }
        .login_admin a{
            text-decoration: none;
            font-weight: bold;
            color: orange;
            cursor: pointer;
            display: block;
        }
        

        /* nav */

    body {
    /* untuk sekarang fontnya sann serif dulu nanti bisa diganti */
    font-family:"Montserrat", sans-serif;
    overflow-x: hidden;
    /* overflow ada yg khusus untuk x, y juga tapi blum dicoba jadi kalau x ada yg bablas bisa sembunyiin */
    }
    nav{
        display: flex;
        justify-content: center;
    }
    .container1{
        background-color: orange;
        display: flex;
        width: 100%;
        height: 80px;
    }
    .container1 ul{
        padding: 5px 15px ;
        display: flex;
        flex-wrap: wrap;
        margin: 5px;
        align-content: space-around;
    }
    .container1 a{
        text-decoration: none;
        color: white;
        margin: 0px 5px;
        font-weight: bold;
        font-size: 15px;
    }
    nav a:hover{
        color: yellow;
    }

/* toggle menu */

.menu-toggle {
    display: none;
    flex-direction: column;
    height: 20px;
    justify-content: space-between;
    position: relative;
    margin-left: 5%;
    margin-top: 10px;
}

.menu-toggle input {
    position: absolute;
    width: 40px;
    height: 28px;
    left: -5px;
    top: -5px;
    opacity: 0;
    cursor: pointer;
    z-index: 2;
}

.menu-toggle span{
    display: block;
    width: 28px;
    height: 3px;
    background-color: purple;
    border-radius: 3px;
    transition: all 0.5s;
}


.menu-toggle span:nth-child(2) {
    transform-origin: 0 0;
}

.menu-toggle span:nth-child(4) {
    transform-origin: 0 100%;
}

.menu-toggle input:checked ~ span:nth-child(2) {
    transform: rotate(45deg) translate(-1px, 1px);
    background-color: white;
}

.menu-toggle input:checked ~ span:nth-child(4) {
    transform: rotate(-45deg) translate(-1px, 0);
    background-color: white;
}

.menu-toggle input:checked ~ span:nth-child(3) {
    transform: scale(0);
    opacity: 0;
}





        /* tags */
        .container-2{
            width: 99.9%;
            display: flex;
            margin-top: 10%;
            background-color: whitesmoke;
            flex-wrap: wrap;
        }
        .layanan{
            padding: 10px;
            margin: 5px;
            flex:1;
            margin-bottom: 10px;

        }
        .hr{
            height: 5px;
            background-color: orange;
            margin: 5px 0px;
        }

        /* layanan-satu */
        .table{
            display: flex;
        }
        .table li{
            margin: 5px;
        }

        /* layanan-dua */
        .tags2{
            display: flex;
            margin-top: 10px;
            height: 100px; 
            margin: 2px;
            flex-wrap: wrap;
        }
        .layanan.dua a{
            text-decoration: none;
            border: 2px solid;
            color: orange;
            align-items: center;
            display: flex;
            margin: 2px;
            padding: 0px 2px;
        }
        /* sosmed */
        .layanan.tiga img{
            width: 30px;
            height: 30px;
            margin: 5px;
        }

        /* footer */
        .footer{
            display: flex;
            justify-content: center;
            padding: 20px;
            width: 100%;
            background-color: orange;
        }
        .container-end{
            display: flex;
            width: 90%;
            justify-content: space-between;
        }

                /* dropdown */
                .dropdown{
            position: relative;
            display: inline-block;
        }
        .dropbtn {
            color: white;
            font-size: 16px;
            border: none;
            cursor: pointer;
        }
        /* buat menyembunyikan menu*/
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: orange;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }
        .dropdown-content a {
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        .dropdown-content a:hover {
            background-color: gray;
        }
        .dropdown:hover .dropdown-content {
            display: block;
        }

        
@media screen and (max-width: 768px) {
    nav ul {
        width: 50%;
    }
}


@media screen and (max-width : 576px) {
    .menu-toggle {
        display: flex;
    }

    .top-header img{
        margin-left: 20px;
    }
    ul.hp{
        display: none;
    }
    ul.email{
        display: none;
    }

    nav ul {
        position: absolute;
        right: 0;
        top: -5px;
        flex-direction: column;
        width: 80%;
        background-color: #9d14d0 ;
        height: 100vh;
        align-items: center;
        justify-content: space-evenly;
        transform: translateX(100%);
        transition:all 1s;
        opacity: 0;
    }
    nav ul.slide {
        transform: translateX(0);
        opacity: 1;
        }
    }
    </style>
</head>
<body>
    <!-- awal top -->
    <div class="container-top-bar">
        <div class="container">
            <div class="top-header">
                <img src="logo.png">
                <ul>
                    <li><h5 class="font-brand">SMK BUDINIAH 2 CITEUREUP</h5></li>
                    <li><small>Where Tomorrow's Leaders Come Together</small></li>
                </ul>
                <ul class="email">
                    <li><p>smkbudiniah@yahoo.com: smkbudiniah2@gmail.com</p></li>
                    <li><p>pencarian</p></li>
                </ul>
                <ul class="hp">
                <li><p>📞 021-8758744</p></li>
                </ul>
            <div class="login_admin"><a href="halaman_login.php">ADMIN</a></div>
            </div>
        </div>
    </div>
    <!-- akhir top -->
    
    <!-- navigasi -->

        <nav>
        <div class="container1">
        <ul>
            <div><a href="#">HOME</a></div>
            <div><a href="#">PROFIL</a></div>
            <div><a href="#">VISI & MISI</a></div>
            <div class="dropdown">
                <a class="dropbtn">KOMPETENSI KEAHLIAN▾</a>
                <div class="dropdown-content">
                <a href="#">AKUNTANSI DAN KEUANGAN LEMBAGA</a>
                <a href="#">BISNIS DARING DAN PEMASARAN</a>
                <a href="#">REKAYASA PERANGKAT LUNAK</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">DIREKTORI▾</a>
                <div class="dropdown-content">
                <a href="#">DIREKTORI ALUMNI</a>
                <a href="#">DIREKTORI GURU DAN TENAGA PENDIDIKAN</a>
                <a href="#">DIREKTORI PESERTA DIDIK</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">KESISWAAN▾</a>
                <div class="dropdown-content">
                <a href="#">ORGANISASI SISWA INTRA SEKOLAH</a>
                </div>
            </div>
            <div><a href="#">PENDAFTARAN ALUMNI</a></div>
            <div class="dropdown">
                <a class="dropbtn">PPDB 2022-2023▾</a>
                <div class="dropdown-content">
                <a href="#">FORMULIR PPDB</a>
                <a href="#">HASIL SELEKSI</a>
                <a href="#">CETAK FORMULIR</a>
                <a href="#">DOWNLOAD FORMULIR</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">HUBUNGAN INDUSTRI▾</a>
                <div class="dropdown-content">
                <a href="#">KEGIATAN PRAKTEK KERJA LAPANGAN</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">GALERI▾</a>
                <div class="dropdown-content">
                <a href="#">GALERI FOTO</a>
                <a href="#">GALERI VIDEO</a>
                </div>
            </div>
            <div><a href="#">HUBUNGI KAMI</a></div>
        </ul>
            <!-- hamburger -->
            <div class="menu-toggle">
            <input type="checkbox"/>
            <span></span>
            <span></span>
            <span></span>
            </div>
        </div>
        </nav>
    
    <!-- akhir navigasi -->

    <!-- awal isi -->
    <div class="isi"></div>
    <!-- akhir isi -->

    <!-- awal info -->
    <div class="container-2">
        <div class="layanan satu">
            <h4>Hubungi kami</h4>
            <hr class="hr">
            <h4>SMK BUDINIAH 2 CITEUREUP . Where Tomorrow's Leaders Come Together</h4>
            <div class="table">
                <ul>
                    <li>Alamat</li>
                    <li>Telepon</li>
                    <li>Email</li>
                </ul>
                <ul>
                    <li>Jl.Golf Jagorawi No.2 Kranggan</li>
                    <li>021-8758744</li>
                    <li>smkbudiniah@yahoo: smkbudiniah2@gmail.com</li>
                </ul>
            </div>
        </div>
        <div class="layanan dua">
            <h4>Tags</h4>
            <hr class="hr">
            <div class="tags2">
                <a href="#">SEKILAS INFO</a>
                <a href="#">SEKILAS-INFO</a>
                <a href="#">PENGUMUMAN</a>
                <a href="#">BERITA</a>
            </div>
        </div>
        <div class="layanan tiga">
            <h4>Ikuti Kami</h4>
            <hr class="hr">
            <div class="sosmed">
            <a href=""><img src="images/yt.png" class="mr-3 ml-4" data-toggle="tooltip" title="Youtube"></a>
            <a href=""><img src="images/fb.png" class="mr-3 ml-4" data-toggle="tooltip" title="Facebook"></a>
            <a href=""><img src="images/ig.png" class="mr-3" data-toggle="tooltip" title="Instagram"></a>
            </div>
        </div>
    </div>
    <!-- akhir info -->
    
    <!-- awal footer -->
    <div class="footer">
        <div class="container-end">
            
                <small>Copyright © 2024 SMK BUDINIAH 2 CITEUREUP All Right Reserved</small>
                <small>Powered By Raka</small>

        </div>
    </div>
    <!-- akhir footer -->
    <script src="rps.js"></script>
</body>
</html>
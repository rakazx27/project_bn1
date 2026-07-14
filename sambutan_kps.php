<?php
session_start();

if (empty($_SESSION['username'])) {

    header('location:halaman_login.php');
}else{}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK BUDINIAH CITEUREUP</title>
    <link href="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
    <style>
        *{
            padding: 0;
            margin: 0;
            font-family: sans-serif;
            box-sizing: border-box;
        }

        /* top */
        .top-header{
            display: flex;
            background-color: #9d14d0 ;
            padding: 35px 35px;
            color: white;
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
        .logout_admin{
            margin-left: 30px;
        }
        .logout_admin a{
            text-decoration: none;
            font-weight: bold;
            color: orange;
            cursor: pointer;
            display: block;
            position: absolute;
            right: 30px;
        }
        

        /* nav */

    body {
    /* untuk sekarang fontnya sann serif dulu nanti bisa diganti */
    font-family:"Montserrat", sans-serif;
    overflow-x: hidden;
    /* overflow ada yg khusus untuk x, y juga tapi blum dicoba jadi kalau x ada yg bablas bisa sembunyiin */
    background-color: whitesmoke;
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
        padding: 5px 30px ;
        display: flex;
        justify-content: space-evenly;
        width: 100%;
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
            background-color: white;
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
    

        /* isi */

    .isi {
        display: flex;
        justify-content: space-evenly;
        margin-top: 3%;
    }
    .container-isi{
        border: 2px solid orange;
        max-width: 700px;
        padding: 10px;
        background-color: white;
    }
    .container-isi p{
        text-align: justify;
    }


        
    .tautan{
        border: 1px solid ;
        margin: 10% 0 ;
        background-color: white;
        width: 300px;
    }

    .link{
        border: 2px solid orange;
        padding: 10px;
    }
    .link hr{
        height: 2px;
        background-color: orange;
        margin: 10px 0;
    }
    .link a{
        display: flex;
        justify-content: center;
        text-decoration: none;
        text-transform: uppercase;
    }


        /* slider */
.image-slideshow {
  max-width: 1000px;
  position: relative;
  margin: auto;
}
.slide {
  width: 100%;
  height: 500px;
  margin-top: 20px;
}
.fade {
  animation-name: fade;
  animation-duration: 5s;
}
@keyframes fade {
  from {opacity:1}
  to {opacity: 1.5}
}
.btn{
    margin-top: 30px;
}
.btn-success a{
        text-decoration: none;
        border: 1px solid;
        border-radius: 5px;
        padding: 5px;
        color: white;
        background-color: green;
        margin-left: 20px;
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
        margin-left: 25px;
    }
    ul.hp{
        display: none;
    }
    ul.email{
        display: none;
    }

    nav ul {
        position: absolute;
        right: -5px;
        top: -5px;
        flex-direction: column;
        width: 70%;
        background-color: #9d14d0 ;
        height: 100vh;
        align-items: center;
        justify-content: space-evenly;
        transform: translateX(100%);
        transition:all 1s;
        border-left: 2px solid black;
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
                <img src="logo1.png">
                <ul>
                    <li><h5 class="font-brand">SMK BUDINIAH CITEUREUP</h5></li>
                    <li><small>Where Tomorrow's Leaders Come Together</small></li>
                </ul>
                <ul class="email">
                    <li><p><i class="fa fa-envelope" style="margin-right: 5px;"></i>smkbn1ctr@yahoo.co.id</p></li>
                    
                </ul>
                <ul class="hp">
                <li><p><i class="fa fa-phone"></i> 021-87916478</p></li>
                </ul>
            <div class="logout_admin"><a href="logout.php">LOGOUT</a></div>
            </div>
        </div>
    </div>
    <!-- akhir top -->
    
    <!-- navigasi -->

        <nav>
        <div class="container1">
        <ul>
            <div><a href="admin.php"><i class="fa fa-home"></i></a></div>
            <div><a href="profil/profil.php">PROFIL</a></div>
            <div><a href="visi_misi/visi_misi.php">VISI & MISI</a></div>
            <div class="dropdown">
                <a class="dropbtn">KOMPETENSI KEAHLIAN▾</a>
                <div class="dropdown-content">
                <a href="kompetensi/tkj.php">TEKNIK KOMPUTER DAN JARINGAN</a>
                <a href="kompetensi/tkr.php">TEKNIK KENDARAAN RINGAN</a>
                <a href="kompetensi/tpm.php">TEKNIK PEMESINAN</a>
                <a href="kompetensi/tbsm.php">TEKNIK BISNIS DAN SEPEDA MOTOR</a>
                <a href="kompetensi/tav.php">TEKNIK AUDIO VIDEO</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">KESISWAAN▾</a>
                <div class="dropdown-content">
                <a href="kesiswaan/osis.php">ORGANISASI SISWA INTRA SEKOLAH</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">HUBUNGAN INDUSTRI▾</a>
                <div class="dropdown-content">
                <a href="hubungan_industri/pkl.php">KEGIATAN PRAKTEK KERJA LAPANGAN</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">GALERI▾</a>
                <div class="dropdown-content">
                <a href="galeri/foto.php">GALERI FOTO</a>
                <a href="#">GALERI VIDEO</a>
                </div>
            </div>
            <div><a href="hubungi_kami/hubungi_kami.php">HUBUNGI KAMI</a></div>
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



    <div class="isi">
        <div class="isi1">
            <h2>SAMBUTAN KEPALA SEKOLAH</h2>
            <hr style="height: 5px; background-color:orange; margin:20px 0;">
            <div class="container-isi">
            <p>Assalamualaikum Wr. Wb.<br></p>
            <br>
            <p>
            Alhamdulillah segala puji milik Allah SWT, shalawat dan salam senantiasa tercurah atas pemimpin kita Nabi Besar Muhammad SAW.
            Rasa syukur senantiasa kita panjatkan kepada Allah SWT bahwa SMK BUDINIAH dengan segala upaya dan kerja keras semua pihak sampai hari tetap eksis dan mudah-mudahan akan semakin maju dan memberi manfaat sebesar-besarnya kepada masyarakat sekitarnya.
            Seiring perkembangan jaman terutama dalam bidang teknologi dan informasi, maka SMK BUDINIAH pun harus tanggap dan semakin berbenah diri, perkembangan teknologi mutlak melahirkan kompetisi yang semakin ketat, untuk itu perlu persiapan matang utk mewujudkan Sumber Daya Manusia yang kompeten dan profesional.
            Dengan daya dukung yang baik maka SMK BUDINIAH akan siap berkompetisi dan berkontribusi teruatama dalam meningkatkan mutu dan kualitas layanan terhadap masyarakat terutama dalam hal ini adalah layanan informasi publik yang cepat, tepat jelas, dan akuntable.
            Teknologi Informasi Web khususnya akan menjadi sarana dan jembatan informasi yang cepat dan akurat sekaligus memberikan kesempatan kepada stakeholder pendidikan untuk menyampaikan saran-saran, ide dan gagasan yang baik dan membangun guna meningkatkan kualitas untuk menjawab tantangan dan kebutuhan masyarakat akan peran dan fungsi lembaga pendidikan khususnya dalam hal ini adalah SMK BUDINIAH Citeureup-Bogor.
            Demikian dan terimakasih
            </p>
            <br>
            <p> Wassalamualaikum Wr. Wb.</p>
            </div>
        </div>
    
    <div class="laman2">
            <div class="tautan">
                <div class="link">
                <h3>Tautan</h3>
                <hr>
                <a href="https://www.youtube.com/channel/UCUY6QtROOcrz-g4A18SeM6g" target="_blank" style="font-size: 14px;">Youtube SMK Budiniah citeureup</a></div>
                </div>
            </div>
    </div>

    <!-- akhir isi -->

    <!-- awal info -->
    <div class="container-2">
        <div class="layanan satu">
            <h4>Hubungi kami</h4>
            <hr class="hr">
            <h4>SMK BUDINIAH CITEUREUP . Where Tomorrow's Leaders Come Together</h4>
            <div class="table">
                <ul>
                    <li>Alamat</li>
                    <li>Telepon</li>
                    <li>Email</li>
                </ul>
                <ul>
                    <li>Jl.Golf Jagorawi No.2 Kranggan</li>
                    <li>021-87916478</li>
                    <li>smkbn1ctr@yahoo.co.id</li>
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
            <a href="https://www.youtube.com/channel/UCUY6QtROOcrz-g4A18SeM6g" target="_blank"><img src="images/yt.png" class="mr-3 ml-4" data-toggle="tooltip" title="Youtube"></a>
            <a href="https://www.instagram.com/os.budiniah/" target="_blank"><img src="images/ig.png" class="mr-3" data-toggle="tooltip" title="Instagram"></a>
            </div>
        </div>
    </div>
    <!-- akhir info -->
    
    <!-- awal footer -->
    <div class="footer">
        <div class="container-end">
            
                <small>Copyright © 2024 SMK BUDINIAH CITEUREUP All Right Reserved</small>
                <small>Powered By Raka</small>

        </div>
    </div>
    <!-- akhir footer -->
    
    <script src="rps.js"></script>
</body>
</html>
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
    <link rel="stylesheet" href="..css/all.css">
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
            background-color: #9d14d0;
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
    }
    nav{
        display: flex;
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
        flex-wrap: wrap;
        margin: 5px;
        align-items: center;
        justify-content: space-evenly;
        width: 100%;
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

        /* VISMIS */
    .isi {
        display: flex;
        justify-content: space-around;
        margin-top: 3%;
    }
    .isi1{
        border: 1px solid ;
        width: 600px;
        height: 625px;
    }
    .container-isi{
        border: 2px solid orange;
        padding: 10px;
        display: flex;
        flex-direction: column;
        height: 600px;
        max-width: 600px;
        color: black;
        background-color: whitesmoke;
    }
    .container-isi b{
        color: orange;
    }
    .container-isi h2{
        color: orange;
    }
    .visi{
        margin: 2% 0px;
    }
    .visi_isi{
        margin: 5px 0px;
        padding: 5px;
    }
    .visi_isi p{
        margin: 10px 0px;
    }
    .misi{
        margin: 2% 0px;
    }
    .misi_isi{
        margin: 5px 5px;
        padding: 10px 5px;
    }

    
    .kps{
        border: 1px solid;
        display: flex;
        justify-content: center;
        width: 380px;

    }
    .card{
        border: 2px solid orange;
        display: flex;
        flex-direction: column;
    }
    .card .header{
        display: flex;
        justify-content: center;
        padding: 5px;
    }
    .card img{
        height: 500px;
        width: 350px;
    }
    .card .content{
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
        margin: 5px 0;
    }
    .content h5{
        margin: 5px 0;
        opacity: 70%;
        color: orange;
    }
    .content p{
        margin: 10px;
    }
    .content a{
        text-decoration: none;
        color: black;
        color: orange;
    }

    .tautan{
        border: 1px solid ;
        margin: 10% 0 ;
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

    .container-isi{
        min-height: 200px;
        border: none;
    }
    .laman2{
        display: none;
    }
    .container-2{
        display: none;
    }

    .isi1{margin: 0 20px;
    }
    .footer{
        margin-top: 20px;
        position:relative;}
    }
    
    </style>
</head>
<body>
    <!-- awal top -->
    <div class="container-top-bar">
        <div class="container">
            <div class="top-header">
                <img src="../logo1.png">
                <ul>
                    <li><h5 class="font-brand">SMK BUDINIAH CITEUREUP</h5></li>
                    <li><small>Where Tomorrow's Leaders Come Together</small></li>
                </ul>
                <ul class="email">
                    <li><p><i class="fa fa-envelope"></i> smkbn1ctr@yahoo.co.id</p></li>
                </ul>
                <ul class="hp">
                <li><p><i class="fa fa-phone"></i> 021-87916478</p></li>
                </ul>
            <div class="logout_admin"><a href="../logout.php">LOGOUT</a></div>
            </div>
        </div>
    </div>
    <!-- akhir top -->
    
    <!-- navigasi -->

        <nav>
        <div class="container1">
        <ul>
            <div><a href="../admin.php"><i class="fa fa-home"></i></a></div>
            <div><a href="../profil/profil.php">PROFIL</a></div>
            <div><a href="visi_misi.php">VISI & MISI</a></div>
            <div class="dropdown">
                <a class="dropbtn">KOMPETENSI KEAHLIAN▾</a>
                <div class="dropdown-content">
                <a href="../kompetensi/tkj.php">TEKNIK KOMPUTER DAN JARINGAN</a>
                <a href="../kompetensi/tkr.php">TEKNIK KENDARAAN RINGAN</a>
                <a href="../kompetensi/tpm.php">TEKNIK PEMESINAN</a>
                <a href="../kompetensi/tbsm.php">TEKNIK BISNIS DAN SEPEDA MOTOR</a>
                <a href="../kompetensi/tav.php">TEKNIK AUDIO VIDEO</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">KESISWAAN▾</a>
                <div class="dropdown-content">
                <a href="../kesiswaan/osis.php">ORGANISASI SISWA INTRA SEKOLAH</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">HUBUNGAN INDUSTRI▾</a>
                <div class="dropdown-content">
                <a href="../hubungan_industri/pkl.php">KEGIATAN PRAKTEK KERJA LAPANGAN</a>
                </div>
            </div>
            <div class="dropdown">
                <a class="dropbtn">GALERI▾</a>
                <div class="dropdown-content">
                <a href="../galeri/foto.php">GALERI FOTO</a>
                <a href="#">GALERI VIDEO</a>
                </div>
            </div>
            <div><a href="../hubungi_kami/hubungi_kami.php">HUBUNGI KAMI</a></div>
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
            <div class="container-isi">
            <h2>Visi Dan Misi</h2>
            <div class="visi">
                <div class="visi_isi">
                <p><b>VISI</b></p>
                <p>Visi SMK BUDINIAH Kabupaten Bogor : <br>
“Meningkatkan Kualitas IPTEK, IMTAQ dan Relevansi Pendidikan untuk menghasilkan Tamatan yang memiliki Kompetensi dan Daya Saing yang tinggi sebagai Prasarat memasuki lapangan pekerjaan di dunia usaha dan dunia industri pada Era Globalisasi.”</p>
                </div>
            </div>
            <div class="misi">
                <p><b>MISI</b></p>
                <p>Misi SMK BUDINIAH Kabupaten Bogor : <br>
Menyiapkan calon tenaga kerja yang memiliki kompetensi terstandar dengan kedisiplinan dan budaya kerja yang tinggi untuk menjadi manusia unggulan yang cerdas jujur dan mandiri melalui :</p>
                <div class="misi_isi">
                1.Menyiapkan siswa yang beriman dan bertaqwa, berbudi pekerti, cerdas, terampil, sehat jasmani dan rohani.
                <br>
                2.Mengembangkan SDM yang berkualitas dan bertanggung jawab.
                <br>
                3.Menyiapkan sarana prasarana dan kurikulum sesuai tuntutan dunia usaha dan dunia industri.
                <br>
                4.Mengembangkan belajar yang kondusif dengan berakar pada norma dan budaya bangsa serta lingkungan berwawasan Wiyata Mandala.
                <br>
                5.Mengembangkan sistem pendidikan kejuruan yang berstandar nasional atau internasional pada setiap program keahlian.
                </div>
            </div>
            </div>
        </div>
            <div class="laman2">
            <div class="kps">
            <div class="card">
                <div class="header"><img src="../images/kps.webp" alt="Kepala Sekolah" style="padding-top: 10px;"></div>
                <div class="content">
                    <h3>Moch.Nanang Mahfudzi, S.Pd.I</h3>
                    <h5>- Kepala Sekolah -</h5>
                    <p>Assalamualaikum Wr. Wb. Alhamdulillah segala puji milik Allah SWT, shalawat dan salam senantiasa tercurah atas pemimpin kita Nabi Besar Muhammad…</p>
                    <hr>
                    <a href="../sambutan_kps.php">Selengkapnya</a>
                </div>
            </div>
            </div>
            <div class="tautan">
                <div class="link">
                <h3>Tautan</h3>
                <hr>
                <a href="https://www.youtube.com/channel/UCUY6QtROOcrz-g4A18SeM6g" target="_blank">Youtube SMK Budiniah CITEUREUP</a></div>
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
            <a href="https://www.youtube.com/channel/UCUY6QtROOcrz-g4A18SeM6g" target="_blank"><img src="../images/yt.png" class="mr-3 ml-4" data-toggle="tooltip" title="Youtube"></a>
            <a href="https://www.instagram.com/os.budiniah/" target="_blank"><img src="../images/ig.png" class="mr-3" data-toggle="tooltip" title="Instagram"></a>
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
    <script src="../rps.js"></script>
</body>
</html>
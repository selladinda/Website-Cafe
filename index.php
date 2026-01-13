<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Metadata sesuai perintah -->
    <meta name="keywords" content="Ell's Cafe, Cafe dengan nuansa aestetic">
    <meta name="description" content="Website Ell's Cafe">

    <link rel="stylesheet" href="styles/bootstrap.min.css">
    <link rel="shortcut icon" href="assets/logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="styles/styles.css">
    <title>Ell's Cafe</title>
</head>
<body>

    <!-- Navbar dengan class fixed-top agar tetap berada diatas meski halaman di scroll -->
    <nav class="navbar fixed-top navbar-expand-lg navbar-light bg-light p-100">
        <a class="navbar-brand" href="#">
            <img src="assets/logo.jpg" width="30" height="30" class="d-inline-block align-top" alt="">
            Ell's Cafe
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="ml-auto navbar-nav">
                <li class="nav-item active">

 <!-- Isi href dengan # dan id element agar ketika di klik halaman menuju ke element itu -->
                    <!-- Tanda pagar untuk identifikasi bahwa itu adalah ID -->
                    <a class="nav-link" href="#banner">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#menu">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#profile">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Kontak</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Pastikan setiap sesi halaman punya id untuk digunakan di navigasi -->
    <!-- ID Element tidak perlu tanda pagar -->
    <div id="banner" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#banner" data-slide-to="0" class="active"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/cafe.jpg" class="d-block w-100" alt="The Golden Ell">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Ell's Cafe</h5>
                    <p>Tempat di mana kopi dan cerita bertemu. Nikmati secangkir kopi pilihan kami sambil bersantai di suasana yang nyaman dan cozy</p>
                </div>
            </div>
        </div>
    </div>

    <div id="q-menu" class="p-100" style="margin-top: 72px;">
        <div class="row">
            <div class="col-lg-4">

                <!-- Link juga dapat berbentuk card -->
                <a href="#menu" class="card" style="width: 100%;">
                    <img src="assets/coffe.jpg" class="card-img-top" alt="Menu">
                    <a href="#menu" class="placeholder">Menu</a>
                </a>
            </div>
            <div class="col-lg-4">
                <a href="#profile" class="card" style="width: 100%;">
                    <img src="assets/bartender.jpg" class="card-img-top" alt="Menu">
                    <a href="#profile" class="placeholder">Profile</a>
                </a>
            </div>
            <div class="col-lg-4">
                <a href="#contact" class="card" style="width: 100%;">
                    <img src="assets/cafe.jpg" class="card-img-top" alt="Menu">
                    <a href="#contact" class="placeholder">Contact</a>
                </a>
            </div>
        </div>
    </div>

    <!-- Bungkus dalam row untuk membagi bagian utama dan sidebar di kanan -->
    <div class="row">

        <!-- Kolom pertama untuk bagian Menu dan Profile -->
        <div class="col-lg-8">
    <h2 id="menu" class="font-weight-normal p-50 text-center" style="padding-top: 100px;">Menu <b>Kita</h2>
        <div class="row p-50 mt-5" id="menu-section">
            <div class="col-lg-6">
                <h3 class="font-weight-normal mb-3 mt-4">Minuman</h3>
                <div id="drink" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        <li data-target="#drink" data-slide-to="0" class="active">Kopi</li>
                        <li data-target="#drink" data-slide-to="1">Es chocolate</li>
                        <li data-target="#drink" data-slide-to="2">Teh</li>
                </ol>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/coffe.jpg" class="d-block w-100" alt="Drink">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/chocolate.jpg" class="d-block w-100" alt="Drink">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/teh.jpg" class="d-block w-100" alt="Drink">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-target="#drink" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-target="#drink" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </button>
            </div>
        </div>

        <div class="col-lg-6">
            <h3 class="font-weight-normal mb-3 mt-4">Makanan</h3>
            <div id="food" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#food" data-slide-to="0" class="active">Disert</li>
                    <li data-target="#food" data-slide-to="1">Waffle</li>
                    <li data-target="#food" data-slide-to="2">Churros bites</li>
                </ol>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="assets/disert.jpg" class="d-block w-100" alt="food">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/waffle.jpg" class="d-block w-100" alt="food">
                    </div>
                    <div class="carousel-item">
                        <img src="assets/churos.jpg" class="d-block w-100" alt="food">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-target="#food" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-target="#food" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </button>
            </div>
        </div>
    </div>

<!-- Kenapa menggunakan padding atas bukan margin atas berkaitan dengan kerapian ketika dikunjungi menggunakan navigasi -->
    <!-- Bukan cara terbaik cara tercepat -->
    <h2 id="profile" class="font-weight-normal text-center p-50" style="padding-top: 100px;">Profil Kami</h2>
    <div class="p-50" style="padding-right: none;">
        <p class="text-center mt-4">
        Ell's Cafe hadir sebagai oase di tengah hiruk pikuk kota. Kami menciptakan ruang yang hangat dan bersahabat, di mana 
        setiap sudutnya dirancang untuk memberikan kenyamanan maksimal. Dari kopi dengan biji premium yang diseduh oleh barista 
        berpengalaman, hingga aneka hidangan ringan dan berat yang dibuat dengan penuh cinta, setiap menu kami diracik untuk memanjakan 
        lidah Anda.
        Baik Anda mencari tempat tenang untuk bekerja, spot kumpul yang seru bersama teman, atau sekadar butuh waktu sendiri, Ell's Cafe 
        adalah pilihan yang tepat. Kami tidak hanya menyajikan makanan dan minuman, kami juga menawarkan pengalaman yang tak terlupakan.
        </p>
        <iframe class="mt-4" width="100%" height="400" 
            src="https://youtu.be/aTC_RNYtEb0?si=mTv-wWvyPARwi3Do" 
            title="Youtube video player" frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
            allowfullscreen></iframe>
        </div>
    </div>
</div>

<!-- Kolom kedua untuk sidebar yang berisi ulasan pelanggan -->
<div class="col-lg-4 p-3 bg-light pr-4" style="margin-top: 100px;">
    
    <div class="card mb-3" style="width: 100%;">
        <div class="card-body">
            <h5 class="card-title">giselya azalea</h5>
            <h6 class="card-subtitle mb-2 text-muted">Pelanggan Kopi Aestetic</h6>
            <p class="card-text">
                Suka banget sama suasananya, tempatnya aestetic bagus untuk foto-foto. Cocok untuk kerja dan nongkrong
            </p>
            <a href="#" class="card-link">Pelayanan Cukup Baik</a>
            <a href="#" class="card-link">Rasa Otentik</a>
        </div>
    </div>

    <div class="card mb-3" style="width: 100%;">
        <div class="card-body">
            <h5 class="card-title">giselio athalla</h5>
            <h6 class="card-subtitle mb-2 text-muted">Pelanggan Kopi Aestetic</h6>
            <p class="card-text">
                Tempat yang pas untuk kumpul komunitas. Ruangannya cukup luas dan nyaman
            </p>
            <a href="#" class="card-link">Pelayanan Baik</a>
            <a href="#" class="card-link">Menunya menarik</a>
        </div>
    </div>

    <div class="card mb-3" style="width: 100%;">
        <div class="card-body">
            <h5 class="card-title">freya alena</h5>
            <h6 class="card-subtitle mb-2 text-muted">Pelanggan Kopi Aestetic</h6>
            <p class="card-text">
                Benar benar coffee yang menakjubkan, dengan rasa yang bikin nagih dan pelayanan yang sangat memuaskan.
            </p>
            <a href="#" class="card-link">Pelayanan Ramah</a>
            <a href="#" class="card-link">Rasa otentik</a>
        </div>
    </div>

    <div class="card mb-3" style="width: 100%;">
        <div class="card-body">
            <h5 class="card-title">daffa alvaro</h5>
            <h6 class="card-subtitle mb-2 text-muted">Pelanggan Kopi Aestetic</h6>
            <p class="card-text">
                Tempat ini bukan cuma café, tapi juga ruang untuk berkumpul dan bercerita. Suka banget vibes-nya
            </p>
            <a href="#" class="card-link">Pelayanan Baik</a>
            <a href="#" class="card-link">Tempatnya nyaman</a>
        </div>
    </div>

    <div class="card" style="width: 100%;">
        <div class="card-body">
            <h5 class="card-title">velerie nayara</h5>
            <h6 class="card-subtitle mb-2 text-muted">Pelanggan Kopi Aestetic</h6>
            <p class="card-text">
                Pelayanan cepat dan ramah. Tempat ini jadi salah satu favorit saya buat nongkrong bareng teman dan pacar
            </p>
            <a href="#" class="card-link">Pelayanan Ramah</a>
            <a href="#" class="card-link">Rasa yang bikin nagih</a>
        </div>
    </div>
</div>

<!-- Bagian Kontak -->
<div id="contact" class="p-100" style="margin-top: 100px;">
    <h2 class="text-center font-weight-normal">Kontak <b>Kami</b></h2>
    <div class="row mt-5">
        <div class="col-lg-5">
            <div class="mb-3 border-solid border-bottom">
                <h3 class="font-weight-normal">Kopi Aestetic</h3>
                <p>
                Kopi Aestetic adalah café dengan cita rasa kopi otentik dan suasana hangat yang nyaman. Kami menyajikan beragam pilihan kopi, makanan ringan, dan dessert modern, menjadikannya tempat ideal untuk berkumpul, bekerja, maupun bersantai.
                </p>
            </div>

            <div class="mb-4 border-solid border-bottom">
                <div class="row mb-1">
                    <div class="col-sm-4">
                        <div class="row">
                            <div class="col-xs-3 col-sm-3">
                                <img src="assets/instagram.png" width="30" height="30" alt="Instagram" draggable="false">
                            </div>
                            <div class="col-xs-9 col-sm-9">
                                <p>@KopiAestetic</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="row">
                            <div class="col-xs-3 col-sm-3">
                                <img src="assets/instagram.png" width="30" height="30" alt="instagram" draggable="false">
                            </div>
                            <div class="col-xs-9 col-sm-9">
                                <p>@KopiAestetic</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="contact" class="p-100" style="margin-top: 100px;">
    <h2 class="text-center font-weight-normal">Kontak <b>Kami</b></h2>
    <div class="row mt-5">
        <div class="col-lg-5">
            <div class="mb-3 border-solid border-bottom">
                <h3 class="font-weight-normal">Kopi Aestetic</h3>
                <p>
                Kopi Aestetic adalah café dengan cita rasa kopi otentik dan suasana hangat yang nyaman. Kami menyajikan beragam pilihan kopi, makanan ringan, dan dessert modern, menjadikannya tempat ideal untuk berkumpul, bekerja, maupun bersantai.
                </p>
            </div>

            <div class="mb-4 border-solid border-bottom">
                <div class="row mb-1">
                    <div class="col-sm-4">
                        <div class="row">
                            <div class="col-xs-3 col-sm-3">
                                <img src="assets/instagram.png" width="30" height="30" alt="Instagram" draggable="false">
                            </div>
                            <div class="col-xs-9 col-sm-9">
                                <p>@KopiAestetic</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="row">
                            <div class="col-xs-3 col-sm-3">
                                <img src="assets/instagram.png" width="30" height="30" alt="Instagram" draggable="false">
                            </div>
                            <div class="col-xs-9 col-sm-9">
                                <p>@KopiAestetic</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4">
                        <div class="row">
                            <div class="col-xs-3 col-sm-3">
                                <img src="assets/instagram.png" width="30" height="30" alt="Instagram" draggable="false">
                            </div>
                            <div class="col-xs-9 col-sm-9">
                                <p>@KopiAestetic</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <h5 class="font-weight-normal mb-3">Berlangganan  mulai Sekarang</h5>
                <button class="btn btn-danger mb-5">Subscribe!</button>
            </div>
        </div>

        <div class="col-lg-7">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2778.1843731358245!2d111.995465085576921!3d-7.180694927046345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e781306513e62f7%3A0xc9ff9e0dec125e5!2sSMK%20Negeri%204%20Bojonegoro!5e1!3m2!1sid!2sid!4v1578302740461!5m2!1sid!2sid" 
                width="600" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade" 
                width="100%" 
                height="450">
            </iframe>
        </div>
    </div>
</div>

<footer class="mt-5 bg-dark d-flex justify-content-center align-items-center" style="height: 96px;">
    <p style="margin-bottom: 0;" class="text-light">2025 &copy; Sella Dinda Lestari</p>
</footer>

<script src="scripts/jquery-3.7.1.min.js"></script>
<script src="scripts/bootstrap.bundle.min.js"></script>
</body>
</html>
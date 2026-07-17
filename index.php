<?php
include "koneksi.php";
$sql = mysqli_query($conn, "SELECT * FROM barang14");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Warung Munifachakha - Jagonya Sempol & Jajanan Hits</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', Arial, sans-serif; }
body { background: #f4f9f6; color: #2c3e35; } /* Latar belakang krem-kehijauan sangat lembut */

/* NAVBAR - Menggunakan Hijau Telur Asin */
.navbar {
    position: fixed; top: 0; left: 0; width: 100%; height: 75px;
    background: #fff; display: flex; align-items: center;
    justify-content: space-between; padding: 0 40px;
    border-bottom: 3px solid #7fac96; z-index: 100; /* Hijau Telur Asin */
    box-shadow: 0 4px 10px rgba(0,0,0,0.03);
}
.nav-left a { margin-right: 25px; text-decoration: none; color: #5a846e; font-weight: 600; font-size: 14px; transition: color 0.3s; }
.nav-left a:hover { color: #3b5c4b; }
.nav-logo { position: absolute; left: 50%; transform: translateX(-50%); font-size: 22px; font-weight: 800; color: #5a846e; letter-spacing: 0.5px; }
.nav-right i { margin-left: 20px; cursor: pointer; color: #5a846e; font-size: 18px; transition: transform 0.2s; }
.nav-right i:hover { transform: scale(1.1); color: #3b5c4b; }

/* SEARCH BOX */
.search-box {
    position: absolute; left: 50%; transform: translateX(-50%);
    width: 50%; display: none; align-items: center; background: white;
}
.search-box input {
    width: 100%; padding: 10px 45px 10px 15px;
    border: 2px solid #7fac96; border-radius: 20px;
    font-size: 15px; outline: none;
}
.close-search { position: absolute; right: 15px; font-size: 20px; cursor: pointer; color: #7fac96; }

/* SEARCH RESULT */
.search-result {
    position: absolute; top: 75px; left: 50%; transform: translateX(-50%);
    width: 50%; max-height: 400px; background: #fff;
    border: 1px solid #ddd; border-radius: 8px; overflow-y: auto; display: none; z-index: 150;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}
.search-item { display: flex; gap: 15px; padding: 12px; border-bottom: 1px solid #eee; cursor: pointer; align-items: center; }
.search-item:hover { background: #eef6f2; }
.search-item img { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; }

/* HERO BANNER OVERLAY */
.hero { margin-top: 75px; height: 60vh; position: relative; overflow: hidden; }
.hero img { width: 100%; height: 100%; object-fit: cover; }
.hero-overlay {
    position: absolute; inset: 0; background: linear-gradient(rgba(0,0,0,0.25), rgba(0,0,0,0.65));
    display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-align: center;
}
.hero-overlay h1 { font-size: 3rem; text-shadow: 2px 2px 8px rgba(0,0,0,0.6); font-weight: 800; margin-bottom: 5px; }
.hero-overlay p { font-size: 1.2rem; text-shadow: 1px 1px 5px rgba(0,0,0,0.6); color: #cbe3d6; } /* Teks sekunder warna telur asin muda */

/* PRODUCT SECTION */
.product-section { max-width: 1200px; margin: 0 auto; padding: 60px 20px; }
.section-title { text-align: center; margin-bottom: 40px; color: #436653; font-size: 28px; font-weight: 700; position: relative; }
.section-title::after { content: ''; display: block; width: 60px; height: 4px; background: #7fac96; margin: 8px auto 0; border-radius: 2px; }
.product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 30px; }
.product-card { 
    background: #fff; border-radius: 12px; overflow: hidden; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.02); border: 1px solid #e2ece7;
    transition: transform 0.3s, box-shadow 0.3s;
}
.product-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(127,172,150,0.2); }
.product-card img { width: 100%; height: 200px; object-fit: cover; background: #f5f5f5; }
.product-card h3 { padding: 15px 15px 5px; font-size: 16px; color: #2c3e35; font-weight: 600; text-align: center; }
.product-price { padding: 0 15px 15px; color: #436653; font-weight: 700; font-size: 15px; text-align: center; }

/* BIG SLIDER SECTION */
.big-banner { width: 100%; height: 75vh; margin-top: 40px; overflow: hidden; position: relative; }
.big-slider-track { display: flex; height: 100%; transition: .7s cubic-bezier(0.4, 0, 0.2, 1); }
.big-slider-track img { width: 100%; height: 100%; object-fit: cover; flex-shrink: 0; }
.slider-btn {
    position: absolute; top: 50%; transform: translateY(-50%);
    width: 50px; height: 50px; background: rgba(127,172,150,.8); border-radius: 50%;
    color: #fff; border: none; font-size: 20px; cursor: pointer; transition: background 0.3s;
}
.slider-btn:hover { background: #5a846e; }
.slider-prev { left: 20px; }
.slider-next { right: 20px; }

/* LOGIN & REGISTER MODAL */
.login-modal {
    position: fixed; inset: 0; background: rgba(0,0,0,0.4); backdrop-filter: blur(4px);
    display: none; align-items: center; justify-content: center; z-index: 200;
}
.login-container, .register-container {
    width: 100%; max-width: 400px; background: #fff; padding: 35px; border-radius: 16px; 
    color: #333; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.login-container h2, .register-container h2 { color: #436653; margin-bottom: 25px; font-weight: 700; text-align: center; }
.close-btn { position: absolute; top: 15px; right: 20px; cursor: pointer; font-size: 24px; color: #aaa; }
.close-btn:hover { color: #333; }
.input-box { position: relative; margin-bottom: 18px; }
.input-box i { position: absolute; top: 50%; left: 15px; transform: translateY(-50%); color: #7fac96; }
.input-box input, .input-box textarea {
    width: 100%; padding: 12px 15px 12px 45px;
    background: #f7faf8; border: 1px solid #d2e2da; border-radius: 8px; color: #333; outline: none;
}
.input-box input:focus, .input-box textarea:focus { border-color: #7fac96; }
button { width: 100%; padding: 12px; background: #5a846e; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 15px; transition: background 0.3s; }
button:hover { background: #436653; }
.options { text-align: center; margin-top: 15px; }
.options a { color: #5a846e; font-size: 13px; text-decoration: none; font-weight: 500; }

/* FOOTER */
.footer { background: #26382e; padding: 40px 40px 20px; margin-top: 80px; color: #e4ece8; }
.footer-row { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; max-width: 1200px; margin: 0 auto; gap: 20px; }
.footer-logo { font-size: 20px; font-weight: 800; color: #7fac96; }
.footer-cs { font-size: 13px; display: flex; align-items: center; gap: 8px; }
.footer-cs i { font-size: 18px; color: #25D366; }
.footer-social a { color: #7fac96; margin-left: 16px; font-size: 18px; transition: color 0.3s; }
.footer-social a:hover { color: #fff; }
.footer-copy { text-align: center; margin-top: 30px; font-size: 12px; color: #6d8579; border-top: 1px solid #364e41; padding-top: 15px; }

/* Responsive */
@media(max-width: 768px) {
    .navbar { padding: 0 20px; }
    .nav-left { display: none; }
    .search-box, .search-result { width: 80%; }
    .product-section { padding: 40px 20px; }
    .hero-overlay h1 { font-size: 2.2rem; }
    .footer-row { flex-direction: column; text-align: center; }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <a href="/chay14/">HOME</a>
        <a href="/chay14/TRANSAKSI/index.php">MENU</a>
        <a href="/chay14/about.php">TENTANG</a>
    </div>

    <!-- Nama Warung Menggantikan Logo Lama -->
    <div class="nav-logo">
        WARUNG MUNIFACHAKHA
    </div>

    <div class="search-box" id="searchBox">
        <input type="text" id="searchInput" placeholder="Cari sempol, cilok, es...">
        <span class="close-search" id="closeSearch">&times;</span>
    </div>

    <div class="search-result" id="searchResult"></div>

    <div class="nav-right">
        <i class="fa fa-search" id="btnSearch"></i>
        <i class="fa fa-user" id="btnLogin"></i>
        <a href="/chay14/TRANSAKSI/data_keranjang.php">
            <i class="fa fa-shopping-bag"></i>
        </a>
    </div>
</div>

<!-- Hero Banner Awal dengan Suasana Street Food Kuliner -->
<div class="hero">
    <img src="https://images.unsplash.com/photo-1565557623262-b51c2513a641?auto=format&fit=crop&w=1200&q=80">
    <div class="hero-overlay">
        <h1>Warung Munifachakha</h1>
        
    </div>
</div>

<!-- SECTION DAFTAR MENU DARI DATABASE -->
<section class="product-section">
<h2 class="section-title">Menu Jajanan Kita</h2>
<div class="product-grid">
<?php while($row=mysqli_fetch_assoc($sql)){ ?>
<a href="TRANSAKSI/detail_barang.php?idbrg=<?= $row['idbrg']; ?>" style="text-decoration:none;color:inherit">
<div class="product-card">
    <!-- Gambar Produk Dinamis -->
    <img src="ADMIN/GAMBAR/<?= $row['gambar']; ?>" onerror="this.src='https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?auto=format&fit=crop&w=400&q=80';">
    <h3><?= $row['nmbrg']; ?></h3>
    <!-- Ditambahkan kelas harga agar lebih informatif -->
    <div class="product-price">Rp <?= number_format($row['hrgbrg'] ?? 0, 0, ',', '.'); ?></div>
</div>
</a>
<?php } ?>
</div>
</section>

<!-- SLIDER BESAR - Gambar diganti Jajanan & Minuman Segar -->
<div class="big-banner">
<button class="slider-btn slider-prev" id="prevSlide">&#10094;</button>
<button class="slider-btn slider-next" id="nextSlide">&#10095;</button>
<div class="big-slider-track" id="bigSlider">
    <!-- Slide 1: Sempol/Cilok -->
    <img src="https://akcdn.detik.net.id/visual/2023/07/04/ilustrasi-sempol-ayam-1_169.jpeg?w=1200">
    <!-- Slide 2: Kopi / Minuman Blended -->
    <img src="https://awsimages.detik.net.id/community/media/visual/2022/09/01/resep-ayam-asam-manis_43.jpeg?w=1200">
    <!-- Slide 3: Pop Ice / Es Buah Blended -->
    <img src="https://s3-publishing-cmn-svc-prd.s3.ap-southeast-1.amazonaws.com/article/6xHPyXYiPHU1FlNW9v5I1/original/055234500_1585032835-Manfaat-Jus-yang-Perlu-Anda-Ketahui-shutterstock_633179387.jpg">
</div>
</div>

<!-- MODAL LOGIN -->
<div class="login-modal" id="loginModal">
<div class="login-container">
<span class="close-btn" id="closeLogin">&times;</span>
<h2>Login Pelanggan</h2>
<form action="ceklogin.php" method="POST">
<div class="input-box">
    <i class="fa fa-user"></i>
    <input type="text" name="username" placeholder="Username" required>
</div>
<div class="input-box">
    <i class="fa fa-lock"></i>
    <input type="password" name="password" placeholder="Password" required>
</div>
<button>MASUK</button>
<div class="options">
<a href="#" id="openRegister">Belum punya akun? Daftar disini</a>
</div>
</form>
</div>
</div>

<!-- MODAL DAFTAR -->
<div class="login-modal" id="registerModal">
<div class="register-container">
<span class="close-btn" id="closeRegister">&times;</span>
<h2>Daftar Akun Baru</h2>
<form action="cekregister.php" method="POST">
<div class="input-box">
    <i class="fa fa-user"></i>
    <input type="text" name="username" placeholder="Username" required>
</div>
<div class="input-box">
    <i class="fa fa-envelope"></i>
    <input type="email" name="email" placeholder="Email" required>
</div>
<div class="input-box">
    <i class="fa fa-lock"></i>
    <input type="password" name="password" placeholder="Password" required>
</div>
<div class="input-box">
    <i class="fa fa-map"></i>
    <textarea name="alamat" placeholder="Alamat Lengkap Pengiriman" required></textarea>
</div>
<div class="input-box">
    <i class="fa fa-phone"></i>
    <input type="text" name="no_hp" placeholder="No. WhatsApp Aktif" required>
</div>
<div class="input-box">
    <i class="fa fa-city"></i>
    <input type="text" name="kota" placeholder="Kota / Kecamatan" required>
</div>
<button>DAFTAR SEKARANG</button>
<div class="options">
<a href="#" id="backToLogin">Sudah punya akun? Login</a>
</div>
</form>
</div>
</div>

<!-- FOOTER DENGAN MAPS RESPONSIF -->
<footer style="background-color: #1b3022; color: #f0f3f1; padding: 50px 20px 20px 20px; font-family: sans-serif; margin-top: 50px;">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 30px;">
        
        <!-- KOLOM 1: Tentang Warung -->
        <div style="flex: 1; min-width: 250px;">
            <h3 style="color: #ffeb3b; font-size: 1.5rem; margin-bottom: 15px; font-weight: 800;">WARUNG DEPROK MUNIFACHAKHA</h3>
            <p style="font-size: 0.95rem; line-height: 1.6; color: #d0d7d1;">
                Menyajikan kuliner nikmat rasa bintang lima dengan harga kaki lima!
            </p>
            <p style="font-size: 0.95rem; margin-top: 15px; color: #ffeb3b;">
                <strong>Jam Buka:</strong> Setiap Hari (14.00 - 22.00 WIB)
            </p>
        </div>

        <!-- KOLOM 2: Kontak & Sosmed -->
        <div style="flex: 1; min-width: 200px;">
            <h3 style="color: #ffeb3b; font-size: 1.2rem; margin-bottom: 15px; font-weight: 700;">Hubungi Kami</h3>
            <p style="font-size: 0.95rem; margin-bottom: 10px; color: #d0d7d1;">
                📍 Alamat Warung Deprok Munifachakha
            </p>
            <p style="font-size: 0.95rem; margin-bottom: 10px; color: #d0d7d1;">
                📞 WhatsApp: 0895-2585-3203
            </p>
            <p style="font-size: 0.95rem; color: #d0d7d1;">
                📸 Instagram: @warung_munifachakha
            </p>
        </div>

       <!-- KOLOM 3: Google Maps Lokasi Warung (Dengan Pin Merah Langsung) -->
<div style="flex: 1; min-width: 300px;">
    <h3 style="color: #ffeb3b; font-size: 1.2rem; margin-bottom: 15px; font-weight: 700;">Lokasi Map Kami</h3>
    <div style="border-radius: 10px; overflow: hidden; border: 3px solid #ffeb3b; height: 200px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
        
        <!-- Maps dengan koordinat presisi langsung memunculkan titik marker -->
        <iframe 
            src="https://maps.google.com/maps?q=-6.2587269,106.752428&z=17&output=embed" 
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
        
    </div>
</div>

    </div>

    <!-- HAK CIPTA BAWAH -->
    <div style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 40px; padding-top: 20px; text-align: center; font-size: 0.85rem; color: #889f8d;">
        <p>&copy; 2026 Warung Deprok Munifachakha. All Rights Reserved.</p>
    </div>
</footer>
<script>
/* JS SEARCH TOOL */
const btnSearch=document.getElementById("btnSearch");
const searchBox=document.getElementById("searchBox");
const closeSearch=document.getElementById("closeSearch");
const searchInput=document.getElementById("searchInput");
const searchResult=document.getElementById("searchResult");

btnSearch.onclick=()=>{searchBox.style.display="flex";searchInput.focus();}
closeSearch.onclick=()=>{searchBox.style.display="none";searchResult.style.display="none";searchInput.value="";}

searchInput.addEventListener("keyup",()=>{
    if(searchInput.value.length===0){searchResult.style.display="none";return;}
    fetch("search_ajax.php?q="+searchInput.value)
    .then(res=>res.text())
    .then(data=>{
        searchResult.innerHTML=data;
        searchResult.style.display="block";
    });
});

/* JS MODAL SYSTEM */
const btnLogin=document.getElementById("btnLogin");
const loginModal=document.getElementById("loginModal");
const registerModal=document.getElementById("registerModal");
const closeLogin=document.getElementById("closeLogin");
const closeRegister=document.getElementById("closeRegister");
const openRegister=document.getElementById("openRegister");
const backToLogin=document.getElementById("backToLogin");

btnLogin.onclick=()=>loginModal.style.display="flex";
closeLogin.onclick=()=>loginModal.style.display="none";
openRegister.onclick=()=>{loginModal.style.display="none";registerModal.style.display="flex";}
closeRegister.onclick=()=>registerModal.style.display="none";
backToLogin.onclick=()=>{registerModal.style.display="none";loginModal.style.display="flex";}

/* JS BANNER SLIDER */
const slider=document.getElementById("bigSlider");
const slides=slider.children;
let idx=0;
function updateSlide(){slider.style.transform=`translateX(-${idx*100}%)`;}
document.getElementById("nextSlide").onclick=()=>{idx=(idx+1)%slides.length;updateSlide();}
document.getElementById("prevSlide").onclick=()=>{idx=(idx-1+slides.length)%slides.length;updateSlide();}
setInterval(()=>{idx=(idx+1)%slides.length;updateSlide();},5000);
</script>

</body>
</html>
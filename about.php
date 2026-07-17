<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>About | Warung Munifachaka</title>
    <style>
        body { font-family: sans-serif; margin: 0; color: #333; line-height: 1.6; }
        
        /* Header Merah */
        .header { background: #e62b2b; color: white; padding: 20px 50px; font-weight: bold; letter-spacing: 2px; }

        /* Hero Section */
        .hero-section {
            position: relative;
            width: 100%;
            height: 60vh;
            /* GANTI 'foto-tim-anda.jpg' dengan nama file foto Anda */
            background: url('foto-tim-anda.jpg') center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }
        .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); }
        .hero-content { position: relative; z-index: 1; padding: 20px; }
        .hero-content h1 { font-size: 3rem; margin: 0; }

        /* Content Story */
        .story-container { max-width: 800px; margin: 50px auto; padding: 0 20px; text-align: center; }
        .story-container p { font-size: 1.2rem; color: #555; }

        /* Footer Hitam */
        .footer { background: #1a1a1a; color: white; padding: 40px 50px; margin-top: 50px; text-align: center; }
    </style>
</head>
<body>

<div class="header">
    WARUNG MUNIFACHAKA
</div>

<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>THE MUNIFACHAKA STORY</h1>
        <p>Menghadirkan kebutuhan harian yang mudah dan terjangkau.</p>
    </div>
</section>

<div class="story-container">
    <p>
        Tidak ada yang lebih berkesan daripada warung yang dekat dan mengerti kebutuhan warga sekitar. 
        Warung Munifachaka lahir dari keinginan untuk memberikan akses kemudahan bagi Anda dalam 
        memenuhi kebutuhan pokok sehari-hari.
    </p>
    <p>
        Kami percaya bahwa pelayanan yang jujur dan produk yang berkualitas adalah kunci utama. 
        Dengan semangat melayani, kami hadir untuk menjadi bagian dari keseharian Anda, 
        menyediakan barang-barang pilihan dengan harga yang tetap ramah di kantong.
    </p>
</div>

<div class="footer">
    <p>© 2026 Warung Munifachaka. All rights reserved.</p>
</div>

</body>
</html>
<?php
require_once 'config.php';

// Ambil data gadget terbaru
$query_gadget = "SELECT g.*, k.nama_kategori 
                 FROM gadget g 
                 JOIN kategori k ON g.id_kategori = k.id_kategori 
                 WHERE g.status = 'Tersedia' 
                 ORDER BY g.created_at DESC 
                 LIMIT 8";
$result_gadget = mysqli_query($conn, $query_gadget);

// Ambil kategori
$query_kategori = "SELECT * FROM kategori";
$result_kategori = mysqli_query($conn, $query_kategori);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GadgetRent - Rental Gadget Premium</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #ffffff;
            color: #1a1a1a;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            padding: 1.2rem 5%;
            border-bottom: 1px solid #f0f0f0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a1a;
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -0.5px;
        }

        .logo i {
            color: #0066ff;
        }

        .nav-links {
            display: flex;
            gap: 3rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #666;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: #1a1a1a;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn {
            padding: 0.65rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-outline {
            background: transparent;
            color: #1a1a1a;
            border: 1px solid #e0e0e0;
        }

        .btn-outline:hover {
            background: #f8f8f8;
        }

        .btn-primary {
            background: #0066ff;
            color: white;
        }

        .btn-primary:hover {
            background: #0052cc;
        }

        /* Hero Section */
        .hero {
            padding: 6rem 5% 4rem;
            text-align: center;
            background: #ffffff;
        }

        .hero h1 {
            font-size: 3.8rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1.5rem;
            letter-spacing: -2px;
            line-height: 1.1;
        }

        .hero p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2.5rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 400;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 4rem;
        }

        .btn-large {
            padding: 1rem 2.5rem;
            font-size: 1rem;
            border-radius: 10px;
        }

        .search-box {
            max-width: 650px;
            margin: 0 auto;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 1.2rem 3.5rem 1.2rem 1.5rem;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            font-size: 1rem;
            background: #fafafa;
            transition: all 0.2s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #0066ff;
            background: #ffffff;
        }

        .search-box i {
            position: absolute;
            right: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 1.2rem;
        }

        /* Stats Section */
        .stats {
            padding: 3rem 5%;
            background: #fafafa;
            border-top: 1px solid #f0f0f0;
            border-bottom: 1px solid #f0f0f0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0066ff;
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            color: #666;
            font-size: 0.95rem;
        }

        /* Categories */
        .categories {
            padding: 5rem 5%;
            background: #ffffff;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 1rem;
            letter-spacing: -1px;
        }

        .section-subtitle {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 3rem;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1.5rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .category-card {
            background: #ffffff;
            padding: 2rem 1.5rem;
            border-radius: 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid #f0f0f0;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-color: #0066ff;
        }

        .category-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #0066ff;
        }

        .category-card h3 {
            font-size: 1rem;
            font-weight: 600;
            color: #1a1a1a;
        }

        /* Products */
        .products {
            padding: 5rem 5%;
            background: #fafafa;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .product-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
            border: 1px solid #f0f0f0;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .product-image {
            width: 100%;
            height: 240px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 4rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .product-info {
            padding: 1.8rem;
        }

        .product-category {
            color: #0066ff;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .product-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0.8rem 0 0.3rem;
            color: #1a1a1a;
            letter-spacing: -0.5px;
        }

        .product-merk {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 1.2rem;
        }

        .product-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a1a1a;
            margin: 1.2rem 0;
            letter-spacing: -1px;
        }

        .product-price span {
            font-size: 0.9rem;
            color: #999;
            font-weight: 400;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
        }

        .product-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            background: #e8f5e9;
            color: #2e7d32;
        }

        .btn-rent {
            padding: 0.8rem 1.5rem;
            background: #0066ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-rent:hover {
            background: #0052cc;
            transform: scale(1.02);
        }

        /* Features */
        .features {
            padding: 5rem 5%;
            background: #ffffff;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 3rem;
            max-width: 1200px;
            margin: 3rem auto 0;
        }

        .feature-item {
            text-align: center;
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: #f0f7ff;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .feature-icon i {
            font-size: 2rem;
            color: #0066ff;
        }

        .feature-item h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: #1a1a1a;
        }

        .feature-item p {
            color: #666;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            background: #1a1a1a;
            color: #999;
            padding: 4rem 5% 2rem;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-logo i {
            color: #0066ff;
        }

        .footer-desc {
            color: #999;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .footer h4 {
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1.2rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #999;
            text-decoration: none;
            transition: color 0.2s;
            font-size: 0.95rem;
        }

        .footer-links a:hover {
            color: #ffffff;
        }

        .footer-bottom {
            padding-top: 2rem;
            border-top: 1px solid #333;
            text-align: center;
            color: #666;
            font-size: 0.9rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: #2a2a2a;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            transition: all 0.2s;
        }

        .social-links a:hover {
            background: #0066ff;
            color: #ffffff;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .nav-links {
                display: none;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .hero-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-cube"></i>
                GadgetRent
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="catalog.php">Katalog</a></li>
                <li><a href="about.php">Tentang Kami</a></li>
                <li><a href="contact.php">Kontak</a></li>
            </ul>
            <div class="nav-buttons">
                <a href="login.php" class="btn btn-outline">Masuk</a>
                <a href="register.php" class="btn btn-primary">Daftar Gratis</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Sewa Gadget Premium<br>Untuk Kebutuhan Anda</h1>
        <p>Akses teknologi terkini tanpa perlu membeli. Lebih hemat, fleksibel, dan terpercaya untuk semua kebutuhan digital Anda.</p>
        <div class="hero-buttons">
            <a href="catalog.php" class="btn btn-primary btn-large">Jelajahi Katalog</a>
            <a href="#products" class="btn btn-outline btn-large">Lihat Gadget</a>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <h3>500+</h3>
                <p>Gadget Tersedia</p>
            </div>
            <div class="stat-item">
                <h3>2000+</h3>
                <p>Pelanggan Puas</p>
            </div>
            <div class="stat-item">
                <h3>24/7</h3>
                <p>Customer Support</p>
            </div>
            <div class="stat-item">
                <h3>100%</h3>
                <p>Aman & Terpercaya</p>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories" id="categories">
        <h2 class="section-title">Kategori Gadget</h2>
        <p class="section-subtitle">Temukan gadget yang Anda butuhkan dari berbagai kategori pilihan</p>
        <div class="category-grid">
            <?php 
            mysqli_data_seek($result_kategori, 0);
            while($kategori = mysqli_fetch_assoc($result_kategori)): 
            ?>
            <a href="categories/<?= strtolower($kategori['nama_kategori']) ?>.php" style="text-decoration: none;">
                <div class="category-card">
                    <i class="fas <?= $kategori['icon'] ?>"></i>
                    <h3><?= $kategori['nama_kategori'] ?></h3>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Products -->
    <section class="products" id="products">
        <h2 class="section-title">Gadget Terpopuler</h2>
        <p class="section-subtitle">Pilihan gadget terbaik dengan harga sewa yang kompetitif</p>
        <div class="product-grid">
            <?php 
            mysqli_data_seek($result_gadget, 0);
            while($gadget = mysqli_fetch_assoc($result_gadget)): 
            ?>
            <div class="product-card">
                <div class="product-image">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="product-info">
                    <div class="product-category"><?= $gadget['nama_kategori'] ?></div>
                    <h3 class="product-name"><?= $gadget['nama_gadget'] ?></h3>
                    <p class="product-merk"><?= $gadget['merk'] ?></p>
                    <div class="product-price">
                        <?= formatRupiah($gadget['harga_sewa_per_hari']) ?>
                        <span>/hari</span>
                    </div>
                    <div class="product-footer">
                        <span class="product-status">
                            <i class="fas fa-check-circle"></i> Stok: <?= $gadget['stok'] ?>
                        </span>
                        <button class="btn-rent">Sewa</button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <h2 class="section-title">Kenapa Pilih Kami?</h2>
        <p class="section-subtitle">Kemudahan dan kenyamanan adalah prioritas kami</p>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>100% Aman</h3>
                <p>Semua transaksi dijamin aman dengan sistem keamanan berlapis dan asuransi gadget</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3>Pengiriman Cepat</h3>
                <p>Layanan pengiriman express ke seluruh Indonesia dalam 24 jam</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Support 24/7</h3>
                <p>Tim customer service kami siap membantu Anda kapan saja</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3>Harga Terbaik</h3>
                <p>Dapatkan harga sewa paling kompetitif dengan kualitas gadget terjamin</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-grid">
                <div>
                    <div class="footer-logo">
                        <i class="fas fa-cube"></i>
                        GadgetRent
                    </div>
                    <p class="footer-desc">Platform rental gadget terpercaya dengan koleksi terlengkap dan harga terbaik. Akses teknologi terkini tanpa harus membeli.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div>
                    <h4>Produk</h4>
                    <ul class="footer-links">
                        <li><a href="categories/smartphone.php">Smartphone</a></li>
                        <li><a href="categories/laptop.php">Laptop</a></li>
                        <li><a href="categories/tablet.php">Tablet</a></li>
                        <li><a href="categories/kamera.php">Kamera</a></li>
                        <li><a href="categories/gaming.php">Gaming</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Perusahaan</h4>
                    <ul class="footer-links">
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Karir</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Partnership</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Bantuan</h4>
                    <ul class="footer-links">
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Kontak</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 GadgetRent. Semua hak dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>
</body>
</html>
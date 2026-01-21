<?php
require_once '../config.php';

$kategori = 'Tablet';

$query = "SELECT g.*, k.nama_kategori 
          FROM gadget g 
          JOIN kategori k ON g.id_kategori = k.id_kategori 
          WHERE k.nama_kategori = '$kategori' AND g.status = 'Tersedia'
          ORDER BY g.created_at DESC";
$result = mysqli_query($conn, $query);
$total = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $kategori ?> - GadgetRent</title>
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
            background: #fafafa;
            color: #1a1a1a;
        }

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
            text-decoration: none;
        }

        .logo i { color: #0066ff; }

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

        .nav-links a:hover { color: #1a1a1a; }

        .btn {
            padding: 0.65rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #0066ff;
            color: white;
        }

        .breadcrumb {
            padding: 2rem 5%;
            background: #ffffff;
            border-bottom: 1px solid #f0f0f0;
        }

        .breadcrumb-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666;
            font-size: 0.9rem;
        }

        .breadcrumb a {
            color: #0066ff;
            text-decoration: none;
        }

        .page-header {
            padding: 3rem 5% 2rem;
            background: #ffffff;
            text-align: center;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: #666;
            font-size: 1.1rem;
        }

        .product-count {
            margin-top: 1rem;
            color: #999;
            font-size: 0.95rem;
        }

        .products {
            padding: 3rem 5%;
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
            position: relative;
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
        }

        .product-info {
            padding: 1.8rem;
        }

        .product-category {
            color: #0066ff;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .product-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0.8rem 0 0.3rem;
            color: #1a1a1a;
        }

        .product-merk {
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .product-spec {
            color: #666;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .product-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1a1a1a;
            margin: 1.2rem 0;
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
        }

        .btn-rent:hover {
            background: #0052cc;
        }

        .badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #0066ff;
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge.new { background: #4caf50; }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .product-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="../index.php" class="logo">
                <i class="fas fa-cube"></i>
                GadgetRent
            </a>
            <ul class="nav-links">
                <li><a href="../index.php">Beranda</a></li>
                <li><a href="../catalog.php">Katalog</a></li>
                <li><a href="../about.php">Tentang Kami</a></li>
                <li><a href="../contact.php">Kontak</a></li>
            </ul>
            <a href="../login.php" class="btn btn-primary">Masuk</a>
        </div>
    </nav>

    <div class="breadcrumb">
        <div class="breadcrumb-container">
            <a href="../index.php">Beranda</a>
            <i class="fas fa-chevron-right"></i>
            <span>Kategori</span>
            <i class="fas fa-chevron-right"></i>
            <span><?= $kategori ?></span>
        </div>
    </div>

    <div class="page-header">
        <h1><i class="fas fa-tablet-alt"></i> <?= $kategori ?></h1>
        <p>Sewa iPad dan tablet premium untuk produktivitas maksimal</p>
        <div class="product-count"><?= $total ?> produk tersedia</div>
    </div>

    <section class="products">
        <div class="product-grid">
            <?php while($gadget = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                <?php if($gadget['kondisi'] == 'Baru'): ?>
                <span class="badge new">BARU</span>
                <?php endif; ?>
                <div class="product-image">
                    <i class="fas fa-tablet-alt"></i>
                </div>
                <div class="product-info">
                    <div class="product-category"><?= $gadget['nama_kategori'] ?></div>
                    <h3 class="product-name"><?= $gadget['nama_gadget'] ?></h3>
                    <p class="product-merk"><?= $gadget['merk'] ?></p>
                    <p class="product-spec"><?= substr($gadget['spesifikasi'], 0, 60) ?>...</p>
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
</body>
</html>
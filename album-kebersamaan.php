<?php
// Di bagian atas album-kebersamaan.php
include 'config.php';

// Ambil foto dari database untuk album kebersamaan
$photos = [];
if (isset($conn) && $conn) {
    $stmt = $conn->prepare("SELECT * FROM photos WHERE album = 'kebersamaan' ORDER BY id DESC");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $photos[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Album Kebersamaan - Dharma Wanita SMKN 3 Jember</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #FF8C42;
            --primary-light: #FFB380;
            --primary-dark: #E67329;
            --secondary: #F9F5F0;
            --accent: #2C5530;
            --text: #333333;
            --text-light: #666666;
            --white: #FFFFFF;
            --shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--secondary);
            color: var(--text);
            line-height: 1.6;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Header */
        header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            padding: 20px 0;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            height: 50px;
        }

        .logo-text {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--primary);
        }

        .logo-subtext {
            font-size: 0.75rem;
            color: var(--text-light);
            margin-top: -3px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: var(--primary);
            color: var(--white);
            border-radius: 30px;
            transition: var(--transition);
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Album Header */
        .album-header {
            background: linear-gradient(135deg, var(--accent) 0%, #1a3a1f 100%);
            color: var(--white);
            padding: 80px 0 40px;
            text-align: center;
        }

        .album-title {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .album-description {
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* Photos Grid */
        .photos-section {
            padding: 60px 0;
        }

        .photos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .photo-item {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            background-color: var(--white);
        }

        .photo-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .photo-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .photo-caption {
            padding: 15px;
        }

        .photo-caption h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: var(--accent);
        }

        .photo-caption p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, var(--accent) 0%, #1a3a1f 100%);
            color: var(--white);
            padding: 40px 0 20px;
            text-align: center;
        }

        .copyright {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            opacity: 0.7;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .album-title {
                font-size: 2rem;
            }

            .photos-grid {
                grid-template-columns: 1fr;
            }

            .logo-text {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo-container">
                <div class="logo">
                    <img src="images/logoskaga.png" alt="Logo SMKN 3 Jember">
                    <div>
                        <div class="logo-text">SMKN 3 Jember</div>
                        <div class="logo-subtext">Dharma Wanita</div>
                    </div>
                </div>
            </div>
            <a href="index.php#gallery" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Galeri
            </a>
        </div>
    </header>

    <!-- Album Header -->
    <section class="album-header">
        <div class="container">
            <h1 class="album-title">Album Kebersamaan</h1>
            <p class="album-description">Momen berharga kebersamaan anggota Dharma Wanita dalam berbagai acara dan
                kegiatan yang mempererat tali persaudaraan.</p>
        </div>
    </section>

    <!-- Photos Grid -->
    <section class="photos-section">
        <div class="container">
            <div class="photos-grid">
                <?php if (count($photos) > 0): ?>
                    <?php foreach ($photos as $photo): ?>
                        <div class="photo-item">
                            <img src="<?php echo htmlspecialchars($photo['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($photo['title']); ?>" 
                                 class="photo-img"
                                 onerror="this.src='https://via.placeholder.com/300x200?text=Gambar+Tidak+Ditemukan'">
                            <div class="photo-caption">
                                <h3><?php echo htmlspecialchars($photo['title']); ?></h3>
                                <p><?php echo htmlspecialchars($photo['description'] ?? 'Momen kebersamaan anggota Dharma Wanita'); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                        <i class="fas fa-images" style="font-size: 3rem; color: var(--primary-light); margin-bottom: 15px;"></i>
                        <h3 style="color: var(--text-light);">Belum ada foto di album ini</h3>
                        <p style="color: var(--text-light);">Foto akan segera ditambahkan</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2023 Dharma Wanita SMKN 3 Jember. Semua Hak Dilindungi.</p>
            <div class="copyright">
                <p>Album Kebersamaan - Momen Berharga Bersama</p>
            </div>
        </div>
    </footer>
</body>
</html>
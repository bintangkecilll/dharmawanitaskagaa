<?php
// Include config hanya sekali
include 'config.php';
include 'admin-functions.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Variabel untuk pesan sukses/error
$message = '';
$message_type = '';

// Proses tambah foto
if (isset($_POST['add_photo'])) {
    $title = trim($_POST['title']);
    $album = $_POST['album'];
    
    // Upload gambar
    $upload_result = uploadImage($_FILES['image']);
    
    if ($upload_result['success']) {
        if (addPhoto($title, $album, $upload_result['file_path'])) {
            $message = "Foto berhasil ditambahkan!";
            $message_type = "success";
        } else {
            $message = "Terjadi kesalahan saat menambahkan foto.";
            $message_type = "error";
        }
    } else {
        $message = $upload_result['message'];
        $message_type = "error";
    }
}

// Proses edit foto
if (isset($_POST['edit_photo'])) {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $album = $_POST['album'];
    
    // Jika ada file gambar baru diupload
    if ($_FILES['image']['size'] > 0) {
        $upload_result = uploadImage($_FILES['image']);
        
        if ($upload_result['success']) {
            if (updatePhoto($id, $title, $album, $upload_result['file_path'])) {
                $message = "Foto berhasil diupdate!";
                $message_type = "success";
            } else {
                $message = "Terjadi kesalahan saat mengupdate foto.";
                $message_type = "error";
            }
        } else {
            $message = $upload_result['message'];
            $message_type = "error";
        }
    } else {
        // Update tanpa mengganti gambar
        if (updatePhoto($id, $title, $album)) {
            $message = "Foto berhasil diupdate!";
            $message_type = "success";
        } else {
            $message = "Terjadi kesalahan saat mengupdate foto.";
            $message_type = "error";
        }
    }
}

// Proses hapus foto
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    if (deletePhoto($id)) {
        $message = "Foto berhasil dihapus!";
        $message_type = "success";
    } else {
        $message = "Terjadi kesalahan saat menghapus foto.";
        $message_type = "error";
    }
}

// Ambil semua foto untuk ditampilkan
$kebersamaan_photos = getPhotosByAlbum('kebersamaan');
$rapat_photos = getPhotosByAlbum('rapat');
$pelatihan_photos = getPhotosByAlbum('pelatihan');

// Data untuk form edit
$edit_photo = null;
if (isset($_GET['edit'])) {
    $edit_photo = getPhotoById(intval($_GET['edit']));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dharma Wanita SMKN 3 Jember</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2C5530;
            --primary-light: #4A7C59;
            --primary-dark: #1E3A23;
            --secondary: #F8F9FA;
            --accent: #FF8C42;
            --accent-light: #FFB380;
            --text: #333333;
            --text-light: #6C757D;
            --white: #FFFFFF;
            --light-gray: #E9ECEF;
            --border: #DEE2E6;
            --success: #28A745;
            --danger: #DC3545;
            --warning: #FFC107;
            --info: #17A2B8;
            --shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            --shadow-light: 0 2px 8px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s ease;
            --radius: 8px;
            --radius-lg: 12px;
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
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .admin-header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-title {
            font-size: 1.5rem;
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-title i {
            color: var(--accent);
        }

        .admin-nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-nav span {
            color: var(--text-light);
            font-weight: 500;
        }

        .logout-btn {
            background-color: var(--danger);
            color: white;
            padding: 8px 15px;
            border-radius: var(--radius);
            text-decoration: none;
            transition: var(--transition);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .logout-btn:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .message i {
            font-size: 1.2rem;
        }

        .admin-content {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
            margin: 30px 0;
        }

        .admin-sidebar {
            background-color: var(--white);
            border-radius: var(--radius-lg);
            padding: 25px;
            box-shadow: var(--shadow-light);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .sidebar-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 10px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: var(--text);
            text-decoration: none;
            border-radius: var(--radius);
            transition: var(--transition);
            font-weight: 500;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: var(--primary-light);
            color: var(--white);
        }

        .sidebar-menu a i {
            width: 20px;
            text-align: center;
        }

        .admin-main {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .admin-section {
            background-color: var(--white);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: var(--shadow-light);
        }

        .section-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }

        .section-title {
            font-size: 1.4rem;
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-actions {
            display: flex;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--white);
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(44, 85, 48, 0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background-color: var(--primary);
            color: var(--white);
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            font-size: 1rem;
            text-decoration: none;
            justify-content: center;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary {
            background-color: var(--text-light);
        }

        .btn-secondary:hover {
            background-color: var(--text);
        }

        .btn-accent {
            background-color: var(--accent);
        }

        .btn-accent:hover {
            background-color: var(--accent-light);
        }

        .btn-danger {
            background-color: var(--danger);
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.9rem;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        .photo-card {
            background-color: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: var(--transition);
            border: 1px solid var(--border);
        }

        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .photo-img-container {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .photo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .photo-card:hover .photo-img {
            transform: scale(1.05);
        }

        .photo-info {
            padding: 18px;
        }

        .photo-title {
            font-weight: 500;
            margin-bottom: 10px;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .photo-album {
            display: inline-block;
            padding: 4px 10px;
            background-color: var(--light-gray);
            color: var(--text-light);
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 15px;
        }

        .photo-actions {
            display: flex;
            gap: 8px;
        }

        .tab-container {
            margin-bottom: 30px;
        }

        .tabs {
            display: flex;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .tab {
            padding: 12px 24px;
            cursor: pointer;
            transition: var(--transition);
            border-bottom: 3px solid transparent;
            font-weight: 500;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab.active {
            border-bottom: 3px solid var(--primary);
            color: var(--primary);
        }

        .tab:hover {
            color: var(--primary);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: var(--light-gray);
        }

        .empty-state h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--text-light);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: var(--white);
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: var(--shadow-light);
            text-align: center;
            border-top: 4px solid var(--primary);
        }

        .stat-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .file-upload-container {
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 30px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }

        .file-upload-container:hover {
            border-color: var(--primary);
        }

        .file-upload-icon {
            font-size: 2.5rem;
            color: var(--text-light);
            margin-bottom: 15px;
        }

        .file-upload-text {
            color: var(--text-light);
            margin-bottom: 15px;
        }

        .current-image {
            margin-top: 15px;
            padding: 15px;
            background-color: var(--light-gray);
            border-radius: var(--radius);
        }

        @media (max-width: 992px) {
            .admin-content {
                grid-template-columns: 1fr;
            }
            
            .admin-sidebar {
                position: static;
            }
            
            .photo-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .tabs {
                flex-direction: column;
            }
            
            .tab {
                justify-content: center;
            }
            
            .photo-grid {
                grid-template-columns: 1fr;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container header-content">
            <h1 class="admin-title"><i class="fas fa-user-shield"></i> Admin Panel - Dharma Wanita</h1>
            <div class="admin-nav">
                <span><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="admin-content">
            <aside class="admin-sidebar">
                <h2 class="sidebar-title"><i class="fas fa-bars"></i> Menu Admin</h2>
                <ul class="sidebar-menu">
                    <li><a href="#" class="active"><i class="fas fa-images"></i> Kelola Galeri</a></li>
                </ul>
            </aside>

            <main class="admin-main">
                <div class="admin-section">
                    <div class="section-header">
                        <h2 class="section-title"><i class="fas fa-chart-bar"></i> Dashboard Galeri</h2>
                    </div>
                    
                    <div class="stats-container">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-images"></i>
                            </div>
                            <div class="stat-number"><?php echo count($kebersamaan_photos) + count($rapat_photos) + count($pelatihan_photos); ?></div>
                            <div class="stat-label">Total Foto</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-number"><?php echo count($kebersamaan_photos); ?></div>
                            <div class="stat-label">Album Kebersamaan</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <div class="stat-number"><?php echo count($rapat_photos); ?></div>
                            <div class="stat-label">Album Rapat</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="stat-number"><?php echo count($pelatihan_photos); ?></div>
                            <div class="stat-label">Album Pelatihan</div>
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <div class="section-header">
                        <h2 class="section-title">
                            <i class="fas fa-<?php echo $edit_photo ? 'edit' : 'plus-circle'; ?>"></i>
                            <?php echo $edit_photo ? 'Edit Foto' : 'Tambah Foto Baru'; ?>
                        </h2>
                    </div>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <?php if ($edit_photo): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_photo['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="title">Judul Foto</label>
                                <input type="text" id="title" name="title" class="form-control" 
                                       value="<?php echo $edit_photo ? htmlspecialchars($edit_photo['title']) : ''; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="album">Album</label>
                                <select id="album" name="album" class="form-control" required>
                                    <option value="">Pilih Album</option>
                                    <option value="kebersamaan" <?php echo ($edit_photo && $edit_photo['album'] == 'kebersamaan') ? 'selected' : ''; ?>>Kebersamaan</option>
                                    <option value="rapat" <?php echo ($edit_photo && $edit_photo['album'] == 'rapat') ? 'selected' : ''; ?>>Rapat & Koordinasi</option>
                                    <option value="pelatihan" <?php echo ($edit_photo && $edit_photo['album'] == 'pelatihan') ? 'selected' : ''; ?>>Pelatihan & Workshop</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Foto</label>
                            <div class="file-upload-container" onclick="document.getElementById('image').click()">
                                <div class="file-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="file-upload-text">
                                    Klik untuk memilih foto atau seret dan lepas di sini
                                </div>
                                <div class="file-upload-info">
                                    Format yang didukung: JPG, PNG, GIF (Maks. 5MB)
                                </div>
                            </div>
                            <input type="file" id="image" name="image" class="form-control" 
                                   accept="image/*" <?php echo $edit_photo ? '' : 'required'; ?> style="display: none;">
                            
                            <?php if ($edit_photo): ?>
                                <div class="current-image">
                                    <strong>Foto saat ini:</strong> 
                                    <a href="<?php echo $edit_photo['image_path']; ?>" target="_blank">
                                        <?php echo basename($edit_photo['image_path']); ?>
                                    </a>
                                    <br>
                                    <small>Kosongkan jika tidak ingin mengganti foto</small>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group" style="display: flex; gap: 10px;">
                            <button type="submit" name="<?php echo $edit_photo ? 'edit_photo' : 'add_photo'; ?>" class="btn btn-accent">
                                <i class="fas fa-<?php echo $edit_photo ? 'save' : 'plus'; ?>"></i>
                                <?php echo $edit_photo ? 'Update Foto' : 'Tambah Foto'; ?>
                            </button>
                            
                            <?php if ($edit_photo): ?>
                                <a href="admin.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="admin-section">
                    <div class="section-header">
                        <h2 class="section-title"><i class="fas fa-images"></i> Kelola Foto</h2>
                        <div class="section-actions">
                            <button class="btn btn-sm" onclick="selectAllPhotos()">
                                <i class="fas fa-check-square"></i> Pilih Semua
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteSelectedPhotos()">
                                <i class="fas fa-trash"></i> Hapus Terpilih
                            </button>
                        </div>
                    </div>
                    
                    <div class="tab-container">
                        <div class="tabs">
                            <div class="tab active" data-tab="kebersamaan">
                                <i class="fas fa-users"></i> Kebersamaan 
                                <span class="photo-count">(<?php echo count($kebersamaan_photos); ?>)</span>
                            </div>
                            <div class="tab" data-tab="rapat">
                                <i class="fas fa-handshake"></i> Rapat 
                                <span class="photo-count">(<?php echo count($rapat_photos); ?>)</span>
                            </div>
                            <div class="tab" data-tab="pelatihan">
                                <i class="fas fa-graduation-cap"></i> Pelatihan 
                                <span class="photo-count">(<?php echo count($pelatihan_photos); ?>)</span>
                            </div>
                        </div>
                        
                        <!-- Tab Kebersamaan -->
                        <div class="tab-content active" id="kebersamaan">
                            <?php if (count($kebersamaan_photos) > 0): ?>
                                <div class="photo-grid">
                                    <?php foreach ($kebersamaan_photos as $photo): ?>
                                        <div class="photo-card">
                                            <div class="photo-img-container">
                                                <img src="<?php echo htmlspecialchars($photo['image_path']); ?>" 
                                                     alt="<?php echo htmlspecialchars($photo['title']); ?>" 
                                                     class="photo-img"
                                                     onerror="this.src='https://via.placeholder.com/300x200?text=Gambar+Tidak+Ditemukan'">
                                            </div>
                                            <div class="photo-info">
                                                <div class="photo-title"><?php echo htmlspecialchars($photo['title']); ?></div>
                                                <div class="photo-album">Kebersamaan</div>
                                                <div class="photo-actions">
                                                    <a href="admin.php?edit=<?php echo $photo['id']; ?>" class="btn btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="admin.php?delete=<?php echo $photo['id']; ?>" class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-images"></i>
                                    <h3>Belum ada foto di album ini</h3>
                                    <p>Tambahkan foto pertama Anda menggunakan form di atas</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Tab Rapat -->
                        <div class="tab-content" id="rapat">
                            <?php if (count($rapat_photos) > 0): ?>
                                <div class="photo-grid">
                                    <?php foreach ($rapat_photos as $photo): ?>
                                        <div class="photo-card">
                                            <div class="photo-img-container">
                                                <img src="<?php echo htmlspecialchars($photo['image_path']); ?>" 
                                                     alt="<?php echo htmlspecialchars($photo['title']); ?>" 
                                                     class="photo-img"
                                                     onerror="this.src='https://via.placeholder.com/300x200?text=Gambar+Tidak+Ditemukan'">
                                            </div>
                                            <div class="photo-info">
                                                <div class="photo-title"><?php echo htmlspecialchars($photo['title']); ?></div>
                                                <div class="photo-album">Rapat</div>
                                                <div class="photo-actions">
                                                    <a href="admin.php?edit=<?php echo $photo['id']; ?>" class="btn btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="admin.php?delete=<?php echo $photo['id']; ?>" class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-images"></i>
                                    <h3>Belum ada foto di album ini</h3>
                                    <p>Tambahkan foto pertama Anda menggunakan form di atas</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Tab Pelatihan -->
                        <div class="tab-content" id="pelatihan">
                            <?php if (count($pelatihan_photos) > 0): ?>
                                <div class="photo-grid">
                                    <?php foreach ($pelatihan_photos as $photo): ?>
                                        <div class="photo-card">
                                            <div class="photo-img-container">
                                                <img src="<?php echo htmlspecialchars($photo['image_path']); ?>" 
                                                     alt="<?php echo htmlspecialchars($photo['title']); ?>" 
                                                     class="photo-img"
                                                     onerror="this.src='https://via.placeholder.com/300x200?text=Gambar+Tidak+Ditemukan'">
                                            </div>
                                            <div class="photo-info">
                                                <div class="photo-title"><?php echo htmlspecialchars($photo['title']); ?></div>
                                                <div class="photo-album">Pelatihan</div>
                                                <div class="photo-actions">
                                                    <a href="admin.php?edit=<?php echo $photo['id']; ?>" class="btn btn-sm">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                    <a href="admin.php?delete=<?php echo $photo['id']; ?>" class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Yakin ingin menghapus foto ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-images"></i>
                                    <h3>Belum ada foto di album ini</h3>
                                    <p>Tambahkan foto pertama Anda menggunakan form di atas</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Tab functionality
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs and contents
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked tab and corresponding content
                tab.classList.add('active');
                document.getElementById(tab.getAttribute('data-tab')).classList.add('active');
            });
        });

        // Auto-hide messages after 5 seconds
        setTimeout(() => {
            const messages = document.querySelectorAll('.message');
            messages.forEach(message => {
                message.style.opacity = '0';
                message.style.transition = 'opacity 0.5s ease';
                setTimeout(() => message.remove(), 500);
            });
        }, 5000);

        // File upload preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Update upload area with preview
                    const uploadContainer = document.querySelector('.file-upload-container');
                    uploadContainer.innerHTML = `
                        <img src="${e.target.result}" style="max-width: 100%; max-height: 200px; border-radius: 8px; margin-bottom: 10px;">
                        <div>${file.name}</div>
                        <small>Klik untuk mengganti foto</small>
                    `;
                    uploadContainer.style.border = '2px dashed var(--primary)';
                }
                reader.readAsDataURL(file);
            }
        });

        // Placeholder functions for bulk operations
        function selectAllPhotos() {
            alert('Fitur pilih semua foto akan diimplementasikan');
        }

        function deleteSelectedPhotos() {
            alert('Fitur hapus foto terpilih akan diimplementasikan');
        }
    </script>
</body>
</html>
<?php
// Cek apakah file config sudah diinclude
if (!isset($conn)) {
    include 'config.php';
}

// Fungsi untuk mendapatkan semua foto berdasarkan album
function getPhotosByAlbum($album) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM photos WHERE album = ? ORDER BY id DESC");
    $stmt->bind_param("s", $album);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $photos = [];
    while ($row = $result->fetch_assoc()) {
        $photos[] = $row;
    }
    
    return $photos;
}

// Fungsi untuk menambahkan foto
function addPhoto($title, $album, $image_path, $description = '') {
    global $conn;
    
    $stmt = $conn->prepare("INSERT INTO photos (title, album, image_path, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $album, $image_path, $description);
    
    return $stmt->execute();
}

// Fungsi untuk mendapatkan foto berdasarkan ID
function getPhotoById($id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM photos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

// Fungsi untuk mengupdate foto
function updatePhoto($id, $title, $album, $image_path = null, $description = '') {
    global $conn;
    
    if ($image_path) {
        $stmt = $conn->prepare("UPDATE photos SET title = ?, album = ?, image_path = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $title, $album, $image_path, $description, $id);
    } else {
        $stmt = $conn->prepare("UPDATE photos SET title = ?, album = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sssi", $title, $album, $description, $id);
    }
    
    return $stmt->execute();
}

// Fungsi untuk menghapus foto
function deletePhoto($id) {
    global $conn;
    
    // Dapatkan path gambar untuk dihapus dari server
    $photo = getPhotoById($id);
    if ($photo && file_exists($photo['image_path'])) {
        unlink($photo['image_path']);
    }
    
    $stmt = $conn->prepare("DELETE FROM photos WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    return $stmt->execute();
}

// Fungsi untuk mengupload gambar
function uploadImage($file) {
    $target_dir = "uploads/";
    
    // Buat direktori uploads jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $target_file = $target_dir . time() . '_' . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Cek apakah file adalah gambar
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return ["success" => false, "message" => "File bukan gambar."];
    }
    
    // Cek ukuran file (maksimal 5MB)
    if ($file["size"] > 5000000) {
        return ["success" => false, "message" => "Ukuran file terlalu besar. Maksimal 5MB."];
    }
    
    // Izinkan hanya format gambar tertentu
    $allowed_types = ["jpg", "jpeg", "png", "gif", "webp"];
    if (!in_array($imageFileType, $allowed_types)) {
        return ["success" => false, "message" => "Hanya file JPG, JPEG, PNG, GIF & WEBP yang diizinkan."];
    }
    
    // Coba upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ["success" => true, "file_path" => $target_file];
    } else {
        return ["success" => false, "message" => "Terjadi kesalahan saat mengupload file."];
    }
}

// Fungsi untuk mendapatkan semua foto (tanpa filter album)
function getAllPhotos() {
    global $conn;
    
    $stmt = $conn->prepare("SELECT * FROM photos ORDER BY id DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $photos = [];
    while ($row = $result->fetch_assoc()) {
        $photos[] = $row;
    }
    
    return $photos;
}

// Fungsi untuk menghitung jumlah foto per album
function getPhotoCountByAlbum($album) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM photos WHERE album = ?");
    $stmt->bind_param("s", $album);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['count'];
}
?>
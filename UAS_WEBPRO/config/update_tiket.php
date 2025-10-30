<?php
require_once 'config.php';

// Hanya terima method POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Method not allowed');
}

try {
    $conn = getDBConnection();
    $input = getJsonInput();
    
    // Validasi input
    if (empty($input['nama_penonton'])) {
        sendResponse(false, 'Nama penonton tidak boleh kosong');
    }
    
    if (empty($input['tanggal_lahir'])) {
        sendResponse(false, 'Tanggal lahir tidak boleh kosong');
    }
    
    if (empty($input['jenis_tiket'])) {
        sendResponse(false, 'Jenis tiket tidak boleh kosong');
    }
    
    if (empty($input['harga_tiket'])) {
        sendResponse(false, 'Harga tiket tidak boleh kosong');
    }
    
    if (empty($input['jumlah_tiket'])) {
        sendResponse(false, 'Jumlah tiket tidak boleh kosong');
    }
    
    if (empty($input['total_harga'])) {
        sendResponse(false, 'Total harga tidak boleh kosong');
    }
    
    // Escape string untuk keamanan
    $nama_penonton = $conn->real_escape_string($input['nama_penonton']);
    $tanggal_lahir = $conn->real_escape_string($input['tanggal_lahir']);
    $jenis_tiket = $conn->real_escape_string($input['jenis_tiket']);
    $harga_tiket = $conn->real_escape_string($input['harga_tiket']);
    $jumlah_tiket = $conn->real_escape_string($input['jumlah_tiket']);
    $total_harga = $conn->real_escape_string($input['total_harga']);
    
    // Query insert
    $sql = "INSERT INTO tiket_konser (nama_penonton, tanggal_lahir, jenis_tiket, harga_tiket, jumlah_tiket, total_harga) 
            VALUES ('$nama_penonton', '$tanggal_lahir', '$jenis_tiket', '$harga_tiket', '$jumlah_tiket', '$total_harga')";
    
    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        sendResponse(true, 'Tiket berhasil ditambahkan', ['id' => $last_id]);
    } else {
        sendResponse(false, 'Error: ' . $conn->error);
    }
    
    $conn->close();
    
} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage());
}
?>
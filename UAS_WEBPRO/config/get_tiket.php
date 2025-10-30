<?php
require_once 'config.php';

// Hanya terima method GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(false, 'Method not allowed');
}

try {
    $conn = getDBConnection();
    
    // Query untuk mengambil semua data tiket
    $sql = "SELECT * FROM tiket_konser ORDER BY id DESC";
    $result = $conn->query($sql);
    
    if ($result) {
        $tiket = [];
        
        while ($row = $result->fetch_assoc()) {
            $tiket[] = [
                'id' => $row['id'],
                'nama_penonton' => $row['nama_penonton'],
                'tanggal_lahir' => $row['tanggal_lahir'],
                'jenis_tiket' => $row['jenis_tiket'],
                'harga_tiket' => $row['harga_tiket'],
                'jumlah_tiket' => $row['jumlah_tiket'],
                'total_harga' => $row['total_harga']
            ];
        }
        
        sendResponse(true, 'Data berhasil diambil', $tiket);
    } else {
        sendResponse(false, 'Query error: ' . $conn->error);
    }
    
    $conn->close();
    
} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage());
}
?>
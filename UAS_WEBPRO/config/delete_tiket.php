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
    if (empty($input['id'])) {
        sendResponse(false, 'ID tiket tidak boleh kosong');
    }
    
    // Escape string untuk keamanan
    $id = $conn->real_escape_string($input['id']);
    
    // Cek apakah data exists
    $check_sql = "SELECT id FROM tiket_konser WHERE id = '$id'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows === 0) {
        sendResponse(false, 'Data tiket tidak ditemukan');
    }
    
    // Query delete
    $sql = "DELETE FROM tiket_konser WHERE id = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        sendResponse(true, 'Tiket berhasil dihapus');
    } else {
        sendResponse(false, 'Error: ' . $conn->error);
    }
    
    $conn->close();
    
} catch (Exception $e) {
    sendResponse(false, 'Error: ' . $e->getMessage());
}
?>
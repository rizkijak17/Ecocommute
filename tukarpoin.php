<?php
session_start();
require 'db_connection.php'; // File koneksi ke database

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    echo "Anda harus login terlebih dahulu.";
    exit;
}

// Ambil data dari form tukar poin
$nama_hadiah = $_POST['nama_hadiah'];
$poin_hadiah = (int) $_POST['total_poin'];

// Ambil ID user dari sesi
$user_id = $_SESSION['id'];

// Ambil total poin pengguna dari database
$query = "SELECT total_poin FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($total_poin);
$stmt->fetch();
$stmt->close();

// Cek apakah user memiliki cukup poin
if ($total_poin >= $poin_hadiah) {

    // Update total poin di database
    $update_query = "UPDATE users SET total_poin = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param('ii', $total_poin, $id);
    $stmt->execute();
    $stmt->close();

    // Simpan transaksi ke dalam tabel penukaran hadiah (jika diinginkan)
    $insert_query = "INSERT INTO penukaran_hadiah (user_id, hadiah, poin, tanggal) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param('isi', $user_id, $nama_hadiah, $total_poin);
    $stmt->execute();
    $stmt->close();

    // Berikan konfirmasi ke user
    echo "Penukaran berhasil! Anda telah menukarkan " . $nama_hadiah . " dengan " . $poin_hadiah . " poin.";
} else {
    // Poin tidak mencukupi
    echo "Maaf, poin Anda tidak mencukupi untuk menukarkan " . $nama_hadiah . ".";
}
?>


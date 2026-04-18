<?php
session_start();
require 'config/koneksi.php';

// Atur agar output selalu berupa JSON
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama   = trim(htmlspecialchars($_POST['nama']));
    $email  = trim(htmlspecialchars($_POST['email']));
    $subjek = trim(htmlspecialchars($_POST['subjek']));
    $pesan  = trim(htmlspecialchars($_POST['pesan']));

    if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
        echo json_encode(["status" => "error", "pesan" => "Harap isi semua kolom."]);
        exit();
    }

    $query = "INSERT INTO kontak (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)";
    $stmt  = mysqli_prepare($conn, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $subjek, $pesan);
        
        if (mysqli_stmt_execute($stmt)) {
            // KIRIM RESPON SUKSES KE JS
            echo json_encode([
                "status" => "success", 
                "pesan" => "Halo $nama, pesan Anda telah kami terima. Kami akan segera merespon melalui email."
            ]);
        } else {
            echo json_encode(["status" => "error", "pesan" => "Gagal menyimpan ke database."]);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "error", "pesan" => "Sistem database sibuk."]);
    }
    mysqli_close($conn);
    exit();
}
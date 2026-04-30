<?php
header('Content-Type: application/json');
include 'koneksi.php';

$nama_depan = $_POST['nama_depan'];
$nama_belakang = $_POST['nama_belakang'];
$user_name = $_POST['user_name'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);

$foto = "default.png";

if (!empty($_FILES['foto']['name'])) {
    $nama_file = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $ext = pathinfo($nama_file, PATHINFO_EXTENSION);
    $foto = time() . "." . $ext;

    move_uploaded_file($tmp, "uploads_penulis/" . $foto);
}

$query = "INSERT INTO penulis 
(nama_depan, nama_belakang, user_name, password, foto) 
VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sssss", $nama_depan, $nama_belakang, $user_name, $password, $foto);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Penulis berhasil disimpan"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($koneksi)
    ]);
}
?>
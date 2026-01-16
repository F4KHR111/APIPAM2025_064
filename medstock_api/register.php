<?php
header("Content-Type: application/json");
require_once 'koneksi.php';

$data = json_decode(file_get_contents("php://input"));

if (isset($data->nama) && isset($data->email) && isset($data->password)) {
    $nama = $data->nama;
    $email = $data->email;
    $password = $data->password;
    $role = 'user'; // Default role

    // Cek apakah email sudah ada
    $checkQuery = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = mysqli_query($con, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        $response = array('status' => false, 'message' => 'Email sudah terdaftar');
    } else {
        // Insert data
        $sql = "INSERT INTO users (nama_lengkap, email, password, role) VALUES ('$nama', '$email', '$password', '$role')";
        
        if (mysqli_query($con, $sql)) {
            $response = array('status' => true, 'message' => 'Registrasi Berhasil');
        } else {
            $response = array('status' => false, 'message' => 'Gagal Mendaftar');
        }
    }
} else {
    $response = array('status' => false, 'message' => 'Data tidak lengkap');
}

echo json_encode($response);
mysqli_close($con);
?>
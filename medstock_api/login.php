<?php
header("Content-Type: application/json");
require_once 'koneksi.php';

// Menerima input JSON dari Android
$data = json_decode(file_get_contents("php://input"));

if (isset($data->email) && isset($data->password)) {
    $email = $data->email;
    $password = $data->password;

    // Query cek user
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $response = array(
            'status' => true,
            'message' => 'Login Berhasil',
            'role' => $row['role'], // Penting: Mengirim role (admin/user) ke Android
            'nama' => $row['nama_lengkap']
        );
    } else {
        $response = array(
            'status' => false,
            'message' => 'Email atau Password salah'
        );
    }
} else {
    $response = array(
        'status' => false,
        'message' => 'Data tidak lengkap'
    );
}

echo json_encode($response);
mysqli_close($con);
?>
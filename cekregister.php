<?php
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user      = $_POST['username'];
    $email     = $_POST['email'];
    $pass      = $_POST['password'];
    $alamat    = isset($_POST['alamat']) ? $_POST['alamat'] : '';
    $no_hp     = isset($_POST['no_hp']) ? $_POST['no_hp'] : '';
    $kota      = isset($_POST['kota']) ? $_POST['kota'] : '';

    if (empty($user) || empty($email) || empty($pass)) {
        echo "<script>alert('Username, Email, dan Password wajib diisi!'); history.back();</script>";
        exit;
    }

    
    $user   = mysqli_real_escape_string($conn, $user);
    $email  = mysqli_real_escape_string($conn, $email);
    $pass   = mysqli_real_escape_string($conn, $pass);
    $alamat = mysqli_real_escape_string($conn, $alamat);
    $no_hp  = mysqli_real_escape_string($conn, $no_hp);
    $kota   = mysqli_real_escape_string($conn, $kota);

   
    $check_query = mysqli_query($conn, "SELECT * FROM login14 WHERE username = '$user' OR email = '$email'");

    if (mysqli_num_rows($check_query) > 0) {
        echo "<script>
                alert('Username atau Email sudah terdaftar!');
                window.location='register.php';
              </script>";
        exit;
    }

    
    $insert_query = mysqli_query($conn, "
        INSERT INTO login14 (username, password, email, alamat, no_hp, kota)
        VALUES ('$user', '$pass', '$email', '$alamat', '$no_hp', '$kota')
    ");

    if ($insert_query) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan data: " . mysqli_error($conn) . "');
                window.location='register.php';
              </script>";
    }

    mysqli_close($conn);
}
?>
<?php
include "config.php";

$nama     = htmlspecialchars($_POST['nama_lengkap']);
$email    = htmlspecialchars($_POST['email']);
$password = $_POST['password'];
$konfirmasi = $_POST['konfirmasi_password'];


// cek password sama atau tidak
if ($password != $konfirmasi) {

    echo "
    <script>
        alert('Konfirmasi password tidak cocok!');
        window.location='register.php';
    </script>
    ";

    exit;
}


// cek email sudah ada atau belum
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($cek) > 0) {

    echo "
    <script>
        alert('Email sudah digunakan!');
        window.location='register.php';
    </script>
    ";

    exit;
}


// enkripsi password
$password_hash = password_hash($password, PASSWORD_DEFAULT);


// insert user
$query = "INSERT INTO users(nama_lengkap, email, password)
          VALUES('$nama', '$email', '$password_hash')";

$insert = mysqli_query($conn, $query);


if ($insert) {

    // ambil id user
    $user_id = mysqli_insert_id($conn);

    // auto login
    $_SESSION['user_id'] = $user_id;
    $_SESSION['nama'] = $nama;
    $_SESSION['email'] = $email;

    // redirect dashboard
    header("Location: dashboard.php");
    exit;

} else {

    echo "Gagal register!";
}
?>
<?php
include "config.php";

// cek login
if (!isset($_SESSION['user_id'])) {

    header("Location: register.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <style>

        body{
            font-family: Arial;
            background: #f2f2f2;
        }

        .box{
            width: 500px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        a{
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: red;
            color: white;
            padding: 10px 20px;
        }

    </style>

</head>
<body>

<div class="box">

    <h1>Dashboard</h1>

    <p>
        Selamat datang,
        <b><?php echo $_SESSION['nama']; ?></b>
    </p>

    <p>Email: <?php echo $_SESSION['email']; ?></p>

    <a href="logout.php">
        Logout
    </a>

</div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <style>
        body{
            font-family: Arial;
            background: #f2f2f2;
        }

        .container{
            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            background: blue;
            color: white;
            border: none;
            cursor: pointer;
        }

        h2{
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Registrasi Akun</h2>

    <form action="process_register.php" method="POST">

        <input type="text" 
               name="nama_lengkap" 
               placeholder="Nama Lengkap"
               required>

        <input type="email" 
               name="email" 
               placeholder="Email"
               required>

        <input type="password" 
               name="password" 
               placeholder="Password"
               required>

        <input type="password" 
               name="konfirmasi_password" 
               placeholder="Konfirmasi Password"
               required>

        <button type="submit">
            Daftar
        </button>

    </form>

</div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman Suplier</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <?php
    session_start();
    
    // cek apakah yang mengakses halaman ini sudah login
    if($_SESSION['level'] == ""){
        header("location:index.php?pesan=gagal");
    }
    ?>
    
    <div style="padding: 20px;">
        <h1>Halaman Suplier</h1>
        <p>
            Halo <b><?php echo $_SESSION['username']; ?></b>, Anda telah login sebagai <b><?php echo $_SESSION['level']; ?></b>.
        </p>
        
        <h3>Menu Suplier:</h3>
        <ul>
            <li><a href="view.php">Kelola Produk (CRUD)</a></li>
            <li><a href="logout.php">LOGOUT</a></li>
        </ul>
    </div>
</body>
</html>
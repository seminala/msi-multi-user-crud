<!DOCTYPE html>
<html>
<head>
    <title>Pemrograman Internet - Login Multi User Level</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h1>Pemrograman Internet - Login Multi User Level Dengan PHP dan MySQLi</h1>
    
    <?php
    if(isset($_GET['pesan'])){
        if($_GET['pesan']=="gagal"){
            echo "<div class='alert'>Username dan Password tidak sesuai!</div>";
        }
    }
    ?>
    
    <div class="kotak_login">
        <p class="tulisan_login">Silahkan Login</p>
        
        <form action="cek_login.php" method="post">
            <label>Username</label>
            <input type="text" name="username" class="form_login" placeholder="Username .." required="required">
            
            <label>Password</label>
            <input type="password" name="password" class="form_login" placeholder="Password .." required="required">
            
            <input type="submit" class="tombol_login" value="LOGIN">
            
            <br/><br/>
            <center>
                <p>Belum punya akun? <a href="register.php" class="link">Daftar di sini</a></p>
            </center>
        </form>
    </div>
</body>
</html>
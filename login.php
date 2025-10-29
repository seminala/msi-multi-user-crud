<?php session_start(); ?>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div style="padding: 20px;">
        <a href="index.php">Home</a><br />
        
        <?php
        include("connection.php");
        
        if(isset($_POST['submit'])) {
            $user = mysqli_real_escape_string($mysqli, $_POST['username']);
            $pass = mysqli_real_escape_string($mysqli, $_POST['password']);
            
            if($user == "" || $pass == "") {
                echo "<div class='alert'>Either username or password field is empty.</div>";
                echo "<br/>";
                echo "<a href='login.php' class='link'>Go back</a>";
            } else {
                $result = mysqli_query($mysqli, "SELECT * FROM login WHERE username='$user' AND password=md5('$pass')")
                or die("Could not execute the select query.");
                
                $row = mysqli_fetch_assoc($result);
                
                if(is_array($row) && !empty($row)) {
                    $validuser = $row['username'];
                    $_SESSION['valid'] = $validuser;
                    $_SESSION['name'] = $row['name'];
                    $_SESSION['id'] = $row['id'];
                } else {
                    echo "<div class='alert'>Invalid username or password.</div>";
                    echo "<br/>";
                    echo "<a href='login.php' class='link'>Go back</a>";
                }
                
                if(isset($_SESSION['valid'])) {
                    header('Location: view.php');
                }
            }
        } else {
        ?>
        
        <h2>Login</h2>
        <form name="form1" method="post" action="">
            <table width="50%" border="0">
                <tr>
                    <td width="20%">Username</td>
                    <td><input type="text" name="username" class="form_login"></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><input type="password" name="password" class="form_login"></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="submit" value="Submit" class="tombol_login"></td>
                </tr>
            </table>
        </form>
        
        <?php
        }
        ?>
    </div>
</body>
</html>
<?php session_start(); ?>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div style="padding: 20px;">
        <a href="index.php">Home</a><br />
        
        <?php
        include("connection.php");
        
        if(isset($_POST['submit'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $user = $_POST['username'];
            $pass = $_POST['password'];
            
            if($user == "" || $pass == "" || $name == "" || $email == "") {
                echo "<div class='alert'>All fields should be filled. Either one or many fields are empty.</div>";
                echo "<br/>";
                echo "<a href='register.php' class='link'>Go back</a>";
            } else {
                mysqli_query($mysqli, "INSERT INTO login(name, email, username, password) VALUES('$name', '$email', '$user', md5('$pass'))")
                or die("Could not execute the insert query.");
                
                echo "<p style='color: green;'>Registration berhasil!</p>";
                echo "<br/>";
                echo "<a href='login.php' class='link'>Login</a>";
            }
        } else {
        ?>
        
        <h2>Register</h2>
        <form name="form1" method="post" action="">
            <table width="50%" border="0">
                <tr>
                    <td width="20%">Full Name</td>
                    <td><input type="text" name="name" class="form_login"></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="text" name="email" class="form_login"></td>
                </tr>
                <tr>
                    <td>Username</td>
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
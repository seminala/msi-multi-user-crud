<?php session_start(); ?>
<?php
if(!isset($_SESSION['valid'])) {
    header('Location: login.php');
}
?>

<html>
<head>
    <title>Add Data</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div style="padding: 20px;">
        <?php
        include_once("connection.php");
        
        if(isset($_POST['Submit'])) {
            $name = $_POST['name'];
            $qty = $_POST['qty'];
            $price = $_POST['price'];
            $loginId = $_SESSION['id'];
            
            // cek field kosong
            if(empty($name) || empty($qty) || empty($price)) {
                if(empty($name)) {
                    echo "<font color='red'>Name field is empty.</font><br/>";
                }
                if(empty($qty)) {
                    echo "<font color='red'>Quantity field is empty.</font><br/>";
                }
                if(empty($price)) {
                    echo "<font color='red'>Price field is empty.</font><br/>";
                }
                
                echo "<br/><a href='javascript:self.history.back();' class='link'>Go Back</a>";
            } else {
                // masukkan ke dalam database
                $result = mysqli_query($mysqli, "INSERT INTO products(name, qty, price, login_id) VALUES('$name','$qty','$price', '$loginId')");
                
                echo "<font color='green'>Data berhasil ditambahkan.</font>";
                echo "<br/><a href='view.php' class='link'>View Result</a>";
            }
        }
        ?>
    </div>
</body>
</html>
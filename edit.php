<?php session_start(); ?>
<?php
if(!isset($_SESSION['valid'])) {
    header('Location: login.php');
}
?>

<?php
include_once("connection.php");

if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];
    
    // cek fields kosong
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
    } else {
        // update table
        $result = mysqli_query($mysqli, "UPDATE products SET name='$name', qty='$qty', price='$price' WHERE id=$id");
        
        // redirecting ke display page
        header("Location: view.php");
    }
}
?>

<?php
// getting id from url
$id = $_GET['id'];

// selecting data yang terasosiasi dengan id tertentu
$result = mysqli_query($mysqli, "SELECT * FROM products WHERE id=$id");

while($res = mysqli_fetch_array($result)) {
    $name = $res['name'];
    $qty = $res['qty'];
    $price = $res['price'];
}
?>

<html>
<head>
    <title>Edit Data</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div style="padding: 20px;">
        <a href="index.php">Home</a> | <a href="view.php">View Products</a> | <a href="logout.php">Logout</a>
        <br/><br/>
        
        <h2>Edit Product</h2>
        <form name="form1" method="post" action="edit.php">
            <table border="0">
                <tr>
                    <td>Name</td>
                    <td><input type="text" name="name" class="form_login" value="<?php echo $name; ?>"></td>
                </tr>
                <tr>
                    <td>Quantity</td>
                    <td><input type="text" name="qty" class="form_login" value="<?php echo $qty; ?>"></td>
                </tr>
                <tr>
                    <td>Price</td>
                    <td><input type="text" name="price" class="form_login" value="<?php echo $price; ?>"></td>
                </tr>
                <tr>
                    <td><input type="hidden" name="id" value="<?php echo $_GET['id']; ?>"></td>
                    <td><input type="submit" name="update" value="Update" class="tombol_login"></td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
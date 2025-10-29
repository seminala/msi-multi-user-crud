<?php session_start(); ?>
<?php
if(!isset($_SESSION['valid'])) {
    header('Location: login.php');
}
?>

<?php
include_once("connection.php");

// fetching data berdasar descending order
$result = mysqli_query($mysqli, "SELECT * FROM products WHERE login_id=".$_SESSION['id']." ORDER BY id DESC");
?>

<html>
<head>
    <title>View Products</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div style="padding: 20px;">
        <a href="index.php">Home</a> | <a href="add.html">Add New Data</a> | <a href="logout.php">Logout</a>
        <br/><br/>
        
        <h2>Product List</h2>
        <table width='80%' border='1'>
            <tr bgcolor='#CCCCCC'>
                <td><b>Name</b></td>
                <td><b>Quantity</b></td>
                <td><b>Price (Rupiah)</b></td>
                <td><b>Action</b></td>
            </tr>
            <?php
            while($res = mysqli_fetch_array($result)) {
                echo "<tr>";
                echo "<td>".$res['name']."</td>";
                echo "<td>".$res['qty']."</td>";
                echo "<td>Rp ".number_format($res['price'], 0, ',', '.')."</td>";
                echo "<td><a href=\"edit.php?id=$res[id]\">Edit</a> | <a href=\"delete.php?id=$res[id]\" onClick=\"return confirm('Apakah Anda yakin akan menghapus data ini?')\">Delete</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
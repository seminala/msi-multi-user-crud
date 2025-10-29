<?php session_start(); ?>
<?php
if(!isset($_SESSION['valid'])) {
    header('Location: login.php');
}
?>

<?php
include("connection.php");

// getting id dari data melalui url
$id = $_GET['id'];

// delete row dari table
$result = mysqli_query($mysqli, "DELETE FROM products WHERE id=$id");

// redirecting ke display page (view.php)
header("Location: view.php");
?>
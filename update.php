<?php
include("db.php");

if(isset($_POST['update'])){

    $id = $_GET['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publication = $_POST['publication'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $query = "UPDATE books SET 
              title='$title', 
              author='$author', 
              publication='$publication', 
              price='$price', 
              quantity='$quantity'
              WHERE id='$id'";

    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: index.php");
    } else {
        echo " Update Failed!";
    }
}
?>

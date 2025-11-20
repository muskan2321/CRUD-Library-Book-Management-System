<?php
include("db.php");

if(isset($_POST['save'])){

    $title = $_POST['title'];
    $author = $_POST['author'];
    $publication = $_POST['publication'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $query = "INSERT INTO books (title, author, publication, price, quantity)
              VALUES ('$title', '$author', '$publication', '$price', '$quantity')";

    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: index.php");
    } else {
        echo " Failed to insert data!";
    }
}
?>

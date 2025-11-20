<?php
include("db.php");

$id = $_GET['id'];

$query = "DELETE FROM books WHERE id='$id'";
$result = mysqli_query($conn, $query);

if($result){
    header("Location: index.php");
} else {
    echo " Failed to delete!";
}
?>

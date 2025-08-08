<?php
include 'myhead.php';
$id = $_GET['ID'];
$query = "DELETE FROM Products WHERE ID = $id";

if($conn->query($query)){
	header("Location: ../indexes/index-shop.php");
} else {
	echo "Error: ". $conn->error;
}
?>

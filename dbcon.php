<?php
$hn = "localhost";
$un = "root";
$pw = "";
$db = "ecommerce";

$conn = mysqli_connect($hn, $un, $pw, $db);

if ($conn -> connect_error){
	die("F".$conn -> connect_error);
} else {
	echo "S";
}

?>
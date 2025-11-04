<?php
	include("config.php");
	$id = $_GET['id'];
	$sql = "delete from customer where id = '$id' ";
	mysqli_query($con,$sql);
	header('location:viewcustomers.php');
?>
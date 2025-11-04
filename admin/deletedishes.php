<?php
	include("config.php");
	$id = $_GET['id'];
	$sql = "delete from dishes where dish_id = '$id' ";
	mysqli_query($con,$sql);
	header('location:viewdishes.php');
?>
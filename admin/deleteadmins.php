<?php
	include("config.php");
	$id = $_GET['id'];
	$sql = "delete from admin where id = '$id' ";
	mysqli_query($con,$sql);
	header('location:viewadmins.php');
?>
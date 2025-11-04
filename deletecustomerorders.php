<?php
	include("config.php");
	$orderid = $_GET['id'];
	$sql = "delete from dish_orders where order_id = '$orderid' ";
	mysqli_query($con,$sql);
	header('location:customerorders.php');
?>
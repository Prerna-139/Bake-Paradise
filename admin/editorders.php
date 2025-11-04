<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>


<?php
	include("config.php");
	$id = $_GET['id'];
	$sql = "select * from dish_orders where order_id = '$id' ";
	$result = mysqli_query($con,$sql);
	$row = mysqli_fetch_array($result);
?>
<html>
<head>
</head>
<body>
	<?php
		include 'adminheader.php';
	?>

	</br>
	<h1 align="center" style="color: #009688;">EDIT ORDERS</h1>
	</br>

	<form action="" method="post">
<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Oredr ID : <input type="number" name="orderid" value="<?php echo $row['order_id']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Customer ID : <input type="number" name="customerid" value="<?php echo $row['customer_id']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Dish ID : <input type="number" name="dishid" value="<?php echo $row['dish_id']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Quantity : <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Price : <input type="number" name="price" value="<?php echo $row['price']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="submit" name="submit" value="Update" id="submit" style="border: 2px solid red; margin: auto;"> 
</tr></td>
</table>
	</form>
	
	<br/><br/>
	
	<?php
		if(isset($_POST['submit']))
		{
			$con = mysqli_connect("localhost" , "Shubham" , "" , "Bake_Paradise");
			if(!$con)
			{
				die("Not connected" .mysqli_error());
			}	
			echo "Connected Successfully"; 

			$orderid = $_POST['orderid'];
			$customerid = $_POST['customerid'];
			$dishid = $_POST['dishid'];
			$quantity = $_POST['quantity'];
			$price = $_POST['price'];
			$sql = "update dish_orders SET order_id = '$orderid' , customer_id = '$customerid' , dish_id = '$dishid' , quantity = '$quantity' , price = '$price' where order_id = '$id' ";
			mysqli_query($con , $sql);
			echo "Record updated";	
			header('location:vieworders.php');
			$conn->close();	
		}
	?>

	<?php
		include '../footer.php';
	?>	

<?php
	}
	else
	{
		header('location: index.php');
	}
?>
</body>
</html>
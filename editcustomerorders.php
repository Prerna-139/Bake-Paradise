<?php
	session_start();

	if(isset($_SESSION['email']) && isset($_SESSION['password']))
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
		include 'customerheader.php';
	?>

	</br>
	<form action="" method="post">
<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Order ID : <?php echo $row['order_id']; ?>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Customer ID : <?php echo $row['customer_id']; ?>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Dish ID : <?php echo $row['dish_id']; ?>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Quantity : <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Price : <?php echo $row['price']; ?>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="submit" name="submit" value="Update" id="submit" style="border: 2px solid red; margin: auto;"> 
</tr></td>
</table>
	</form>
	<br/>


	<?php
		if(isset($_POST['submit']))
		{
			$con = mysqli_connect("localhost" , "Shubham" , "" , "Bake_Paradise");
			if(!$con)
			{
				die("Not connected" .mysqli_error());
			}	
			

			$orderid = $row['order_id'];

			$customer_id = $_SESSION['id'];
			$dish_id = $row['dish_id'];

	$sql2 = "select * from dishes where dish_id = '$dish_id' ";
	$result2 = mysqli_query($con,$sql2);
	$row2 = mysqli_fetch_array($result2);

			$dishprice = $row2['dish_price'];	
			
			$quantity = $_POST['quantity'];
			$orderprice = $dishprice * $quantity;


			$sql = "update dish_orders SET order_id = '$orderid' , customer_id = '$customer_id' , dish_id = '$dish_id' , quantity = '$quantity' , price = '$orderprice' where order_id = '$id' ";
			mysqli_query($con , $sql);
			
			header('location:customerorders.php');
			$conn->close();	
		}
	?>

<?php
	}
	else
	{
		header('location: login.php');
	}
?>
	<?php
		include 'footer.php';
	?>	
</body>
</html>
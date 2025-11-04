<?php
	session_start();
	if(isset($_SESSION['email']) && isset($_SESSION['password']))
	{
		
?>


<?php
	include("config.php");

	$id = $_GET['id'];
	$sql = "select * from dishes where dish_id = '$id' ";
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
<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: black; border: 1px solid black; padding: 15px; color: white;'>
	<h2>ORDER DISH</h2>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>


	<?php
		echo "<img src='admin/".$row['dish_image']."' alt='' width=150 height=150 style='margin: auto;'/> <br/>";
	?>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>		
		
		
		Dish ID : <?php echo $row['dish_id']; ?>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Dish name : <?php echo $row['dish_name']; ?>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Type : <?php echo $row['dish_type']; ?>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Price : <?php echo $row['dish_price']; ?>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

	<form action="" method="post">	
		
		Quantity :
		<input type="number" name="quantity" id="" placeholder="Enter quantity">
		<br>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="submit" name="submit" value="Submit" id="submit" style="border: 2px solid red; margin: auto;">
</tr></td>
</table>
	</form>
	</br></br>
	
	
	<?php
		if(isset($_POST['submit']))
		{
			$con = mysqli_connect("localhost" , "Shubham" , "" , "Bake_Paradise");
			if(!$con)
			{
				die("Not connected" .mysqli_error());
			}	
			
			$customer_id = $_SESSION['id'];
			$dish_id = $row['dish_id'];

			$price = $row['dish_price'];
			$quantity = $_POST['quantity'];
			$orderprice = $price * $quantity;

			$sql = "insert into dish_orders(customer_id,dish_id,quantity,price)values('$customer_id' , '$dish_id' , '$quantity' , '$orderprice')";
			mysqli_query($con , $sql);

	?>

	
	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">Order placed ! &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
		</div>
	</section>
	</br></br>

	<?php
			
			/*$conn->close();	*/
		}
	?>

	<?php
		include 'footer.php';
	?>


<?php
	}
	else
	{
		header('location: login.php');
	}
?>
</body>
</html>
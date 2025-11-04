<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>
<html>
<head>
	<title>Admin</title>
</head>
<body>
	<?php
		include 'adminheader.php';
	?>
	</br>
	<!------------------------------------Add new order----------------------------------------->
<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: black; border: 1px solid black; padding: 15px; color: white;'>	
	<h2>ADD NEW ORDER</h2>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
	
	<form action="" method="post">
		Customer ID : <input type="number" name="customerid" required>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>	
		Dish ID : <input type="number" name="dishid" required>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Quantity : <input type="number" name="quantity" required>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Price : <input type="number" name="price" required>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="submit" name="submit" value="Submit" id="submit" style="border: 2px solid red; margin: auto;"/>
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
			

			$customerid = $_POST['customerid'];
			$dishid = $_POST['dishid'];
			$quantity = $_POST['quantity'];
			$price = $_POST['price'];
			$sql = "insert into dish_orders(customer_id,dish_id,quantity,price)values('$customerid' , '$dishid' , '$quantity' , '$price')";
			mysqli_query($con , $sql);
			
	?>
	
	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">Order Placed successfully ! &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
		</div>
	</section>
	</br></br>


	<?php

		}
	?>

	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">View all orders &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
			<button type="button" onclick="window.location.href='vieworders.php'" style="font-weight: 2px; font-size: 15px; background: #009688;"><span></span>ORDERS</button></p>
		</div>
	</section>

	<br/><br/>


<?php
	}
	else
	{
		header('location: index.php');
	}
?>
	<?php
		include '../footer.php';
	?>
</body>
</html>
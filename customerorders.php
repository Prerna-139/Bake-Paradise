<?php
	session_start();

	if(isset($_SESSION['email']) && isset($_SESSION['password']))
	{
		
?>
<html>
<head>
</head>
<body>
	<?php
		include 'customerheader.php';
	?>

	
	<br/>
	<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important;">
		<tr style="background-color:skyblue">
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Order ID</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Customer ID</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Dish ID</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Quantity</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Price</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Delete</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Edit</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Status</h3></th>
		</tr>
		<?php
			include("config.php");

			$results_per_page = 2;

			$customerid = $_SESSION['id'];

			$sql = "Select * from dish_orders where customer_id = $customerid";
			$result = mysqli_query($con,$sql);
			$i=1;
			while($row = mysqli_fetch_array($result))
			{
				if($i%2==0)
				{
					$color="#009688";
				}
				else
				{
					$color="#008073";
				}
		?>
				<tr style="background-color:<?php echo $color; ?>">
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['order_id']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['customer_id']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['dish_id']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['quantity']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['price']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo "<a href = deletecustomerorders.php?id=$row[order_id] style='color: blue;'> Delete </a>" ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo "<a href = editcustomerorders.php?id=$row[order_id] style='color: blue;'> Edit </a>" ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo "<a href = editcustomerorders.php?id=$row[order_id] style='color: blue;'> Order Placed </a>" ?></h2></td>
				</tr>
		<?php	
				$i++;	
			}
		?>
	</table>
	<br/>

	
	<?php
		mysqli_close($con);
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
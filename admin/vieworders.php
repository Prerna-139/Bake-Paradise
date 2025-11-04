<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>


<html>
<head>
</head>
<body>
	<?php
		include 'adminheader.php';
	?>

	
	<br/>
	<h1 align="center" style="color: #009688;">ORDERS</h1>
	</br>
	<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important;">
		<tr style="background-color:skyblue">
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Order ID</th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Customer ID</th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Dish ID</th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Quantity</th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Price</th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Status</th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Edit</th>
		</tr>
		<?php
			include("config.php");

			$results_per_page = 2;

			$sql = "Select * from dish_orders";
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
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo "<a href = deleteorders.php?id=$row[order_id] style='color: blue;'> Delivered </a>" ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo "<a href = editorders.php?id=$row[order_id] style='color: blue;'> Edit </a>" ?></h2></td>
				</tr>
		<?php	
				$i++;	
			}
		?>
	</table>
	<br/><br/>

	
	<?php
		mysqli_close($con);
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
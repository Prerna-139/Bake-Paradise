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
	<h1 align="center" style="color: #009688;">CUSTOMERS</h1>
	</br>
	<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important;">
		<tr style="background-color:skyblue">
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">ID</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Email</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Password</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">First name</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Last name</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Gender</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Age</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Contact</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Address</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Pincode</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Delete</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Edit</h4></th>
		</tr>
		<?php
			include("config.php");

			$results_per_page = 2;

			$sql = "Select * from customer";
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
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['id']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2x; color: white;'><h5><?php echo $row['email']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['password']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['firstname']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['lastname']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['gender']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['age']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['contact']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['address']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo $row['pincode']; ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo "<a href = deletecustomers.php?id=$row[id] style='color: blue;'> Delete </a>" ?></h5></td>
					<td style='border: 2px solid black; padding: 2px; color: white;'><h5><?php echo "<a href = editcustomers.php?id=$row[id] style='color: blue;'> Edit </a>" ?></h5></td>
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
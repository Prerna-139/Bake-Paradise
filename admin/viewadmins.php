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

	<h1 align="center" style="color: #009688;">ADMINS</h1>
	</br>
	<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important;">
		<tr style="background-color:skyblue">
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">ID</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Name</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Email</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Password</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Delete</h3></th>
		    <th style='background: black; border: 2px solid black; padding: 25px; color: white;'><h3 align="center">Edit</h3></th>
		</tr>
		<?php
			include("config.php");

			$results_per_page = 2;

			$sql = "Select * from admin";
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
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['id']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['name']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['email']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo $row['password']; ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo "<a href = deleteadmins.php?id=$row[id] style='color: blue;'> Delete </a>" ?></h2></td>
					<td style='border: 2px solid black; padding: 15px; color: white;'><h2><?php echo "<a href = editadmins.php?id=$row[id] style='color: blue;'> Edit </a>" ?></h2></td>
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

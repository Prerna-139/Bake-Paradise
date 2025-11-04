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
	<h1 align="center" style="color: #009688;">FEEDBACKS</h1>
	</br>

	<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important;">
		<tr style="background-color:skyblue">
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">ID</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Name</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Contact</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Email</h4></th>
		    <th style='background: black; border: 2px solid black; padding: 15px; color: white;'><h4 align="center">Message</h4></th>
		</tr>
		<?php
			include("config.php");

			$results_per_page = 2;

			$sql = "Select * from feedback";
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
					<td style='border: 2px solid black; padding: 5px; color: white;'><h5><?php echo $row['id']; ?></h5></td>
					<td style='border: 2px solid black; padding: 5px; color: white;'><h5><?php echo $row['name']; ?></h5></td>
					<td style='border: 2px solid black; padding: 5px; color: white;'><h5><?php echo $row['contact']; ?></h5></td>
					<td style='border: 2px solid black; padding: 5px; color: white;'><h5><?php echo $row['email']; ?></h5></td>
					<td style='border: 2px solid black; padding: 5px; color: white;'><h5><?php echo $row['message']; ?></h5></td>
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

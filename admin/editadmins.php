<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>



<?php
	include("config.php");
	$id = $_GET['id'];
	$sql = "select * from admin where id = '$id' ";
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
	<h1 align="center" style="color: #009688;">EDIT ADMIN</h1>
	</br>
	<form action="" method="post">
<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
		

		Admin name : <input type="text" name="fname" value="<?php echo $row['name']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Email : <input type="text" name="email" value="<?php echo $row['email']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Password : <input type="password" name="pass" value="<?php echo $row['password']; ?>">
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

			$fname = $_POST['fname'];
			$pass = $_POST['pass'];
			$email = $_POST['email'];
			$sql = "update admin SET name = '$fname' , password = '$pass' , email = '$email' where id = '$id' ";
			mysqli_query($con , $sql);
			echo "Record updated";	
			header('location:viewadmins.php');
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
<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>


<?php
	include("config.php");
	$i_d = $_GET['id'];
	$sql = "select * from customer where id = '$i_d' ";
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
	<h1 align="center" style="color: #009688;">EDIT CUSTOMER</h1>
	</br>

	<form action="" method="post">
<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

		ID : <input type="number" name="id" value="<?php echo $row['id']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Email : <input type="email" name="email" value="<?php echo $row['email']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Password : <input type="password" name="password" value="<?php echo $row['password']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		First name : <input type="text" name="firstname" value="<?php echo $row['firstname']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Last name : <input type="text" name="lastname" value="<?php echo $row['lastname']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

		Age : <input type="number" name="age" value="<?php echo $row['age']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Gender : <input type="text" name="gender" value="<?php echo $row['gender']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Contact : <input type="number" name="contact" value="<?php echo $row['contact']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Address : <input type="text" name="address" value="<?php echo $row['address']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Pincode : <input type="number" name="pincode" value="<?php echo $row['pincode']; ?>">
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

			$id = $_POST['id'];
			$email = $_POST['email'];
			$password = $_POST['password'];
			$firstname = $_POST['firstname'];
			$lastname = $_POST['lastname'];

			$age = $_POST['age'];
			$gender = $_POST['gender'];
			$contact = $_POST['contact'];
			$address = $_POST['address'];
			$pincode = $_POST['pincode'];

			$sql = "update customer SET id = '$id' , firstname = '$firstname' , lastname = '$lastname' , password = '$password' , email = '$email' , address = '$address' , age = '$age' , gender = '$gender' , contact = '$contact' , pincode = '$pincode' where id = '$i_d' ";
			mysqli_query($con , $sql);
			echo "Record updated";	
			header('location:viewcustomers.php');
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
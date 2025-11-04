<!DOCTYPE html>
<?php
	session_start();
?>
<html>
<head>
	<title>The Bake Paradise</title>
</head>

<body>
	<?php
		include 'header.php';
	?>
	
	<!-----------------------------Login------------------------------->
	<div class="div2">
	<div class="main"><br><br>
		<div class="feedback">
			<h2>Login</h2>
			<form id="feedback" method="post" action="">
				<label> Email : </label>
				<br>
				<input type="email" name="email" id="data" placeholder="Enter valid Email" required>
				<br><br>
				<label>Password : </label>
				<br>
				<input type="password" name="password" id="data" placeholder="Password" required>
				<br><br><br>
				<input type="submit" value="Login" name="submit" id="submit" style="border: 2px solid red;">
			</form>
		</div><br><br>
	</div>
	</div>
	

<?php
	if(isset($_POST['submit']))
	{
		include("config.php");
		$email = $_POST['email'];
		$password = $_POST['password'];
		$sql = "select * from customer where email = '$email' and password = '$password'";
		$result = mysqli_query($con , $sql);	
		$count = mysqli_num_rows($result);
	$row = mysqli_fetch_array($result);
		if($count>0)
		{
			//session_start();
			$_SESSION['email']=$email;
			$_SESSION['password']=$password;
			$_SESSION['id']=$row['id'];
			header('location:userview.php');
		}
		else
		{
			


	?>





	
	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">Invalid User.. &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
		</div>
	</section>
	</br></br>

	<?php
		}
	}
?>




	<?php
		include 'footer.php';
	?>
</body>
</html>
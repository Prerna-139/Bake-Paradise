<?php
	session_start();

	if(isset($_SESSION['email']) && isset($_SESSION['password']))
	{
?>
	


<!DOCTYPE html>
<html>
<head>
	<title>The Bake Paradise</title>
</head>

<body>
	<?php
		include 'customerheader.php';
	?>
	
	<!-----------------------------Feedback------------------------------->
	<div class="div1">
	<div class="main"><br><br>
		<div class="feedback">
			<h2>Send Feedback</h2>
			<form id="feedback" method="post" action="">
				<label>Name : </label>
				<br>
				<input type="text" name="name" id="data" placeholder="Enter Name" required>
				<br><br>
				<label> Contact Number : </label>
				<br>
				<input type="number" name="contact" id="data" placeholder="Enter Contact Number" required>
				<br><br>
				<label> Email : </label>
				<br>
				<input type="email" name="email" id="data" placeholder="Enter valid Email" required>
				<br><br>
				<label> Message : </label>
				<br>
				<textarea rows="4" cols="50" name="message" id="data" placeholder="Your message" required></textarea>
				<br><br>
				<input type="submit" value="Submit" name="submit" id="submit" style="border: 2px solid red;">
			</form>
		</div><br><br>
	</div>
	</div>
	



	<?php
		if(isset($_POST['submit']))
		{
			$con = mysqli_connect("localhost" , "Shubham" , "" , "Bake_Paradise");
			if(!$con)
			{
				die("Not connected" .mysqli_error());
			}	
			
			$name = $_POST['name'];
			$contact = $_POST['contact'];
			$email = $_POST['email'];
			$message = $_POST['message'];
			$sql = "insert into feedback(name,contact,email,message)values('$name' , '$contact' , '$email' , '$message')";
			mysqli_query($con , $sql);

	?>

	</br></br>
	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">Feedback sent ! &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
		</div>
	</section>
	</br></br>

	<?php

		}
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
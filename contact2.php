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
	
	<!---------------------------------Contact--------------------------------->
	</br>
	<section id="contact">
	<div class="container"> 
		<h1 align="center">Contact Details</h1><br>
		<div class="row">
			<div class="col-md-6  contact-info"> 
				<br>
				<div class="detail"><b>Address:</b> <i class="fa fa-map-marker"></i> XYZ , Amritsar , India
				</div>
				<div class="detail"><b>Contact Number:</b> <i class="fa fa-phone"></i> 9876543210
				</div>
				<div class="detail"><b>Email:</b> <i class="fa fa-envelope-o"></i> TheIndianDose@gmail.com
				</div>
				<div class="detail"><b>Get Social:</b>
					<a href="#"><i class="fa fa-facebook"></i></a>
					<a href="#"><i class="fa fa-whatsapp"></i></a>
					<a href="#"><i class="fa fa-twitter"></i></a>
					<a href="#"><i class="fa fa-instagram"></i></a>
				</div>
			</div>
			
			<div class="col-md-6 imglogo"> </br>
				<img src="images/contact.jpg" height="300px" width="600px" style="border: 2px solid white;">
			</div>
		</div><br>
	</div>
	</section>
	<br>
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
	
	</br>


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
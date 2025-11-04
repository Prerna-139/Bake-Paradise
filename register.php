<!DOCTYPE html>
<html>
<head>
	<title>The Bake Paradise</title>
</head>

<body>
	<?php
		include 'header.php';
	?>
	
	<!-----------------------------Register------------------------------->
	<div class="div3">
	<div class="main"><br><br>
		<div class="feedback">
			<h2>Register</h2>
				<form action="" method="post"  id="feedback">
				<label>First Name : </label>
				<br>
				<input type="text" name="fname" id="data" placeholder="Enter First Name" required>
				<br><br>
				<label>Last Name : </label>
				<br>
				<input type="text" name="lname" id="data" placeholder="Enter Last Name" required>
				<br><br>
		<label> Contact Number : </label>
				<br>
		<input type="number" name="contact" id="data" placeholder="Enter Contact Number" required>
		<br/><br/>
		<label> Email : </label>
				<br>
		<input type="email" name="email" id="data" placeholder="Enter valid Email" required>
		<br/><br/>
		<label> Password : </label>
				<br>
		<input type="password" name="pass" id="data" placeholder="Password" required>
		<br/><br/>
				<label>Gender : </label>
				<br>
				&nbsp;
				<input type="radio" name="gender" id="male" value="male" required>
				&nbsp;&nbsp;&nbsp;				
				<label>Male </label>
				&nbsp;&nbsp;&nbsp;&nbsp;
				<input type="radio" name="gender" id="female" value="female" required>
				&nbsp;&nbsp;&nbsp;			
				<label>Female </label>
				<br><br>
				<label> Age : </label>
				<br>
				<input type="number" name="age" id="data" placeholder="Enter Age" required>
				<br><br>
				<label> Pincode : </label>
				<br>
				<input type="number" name="pincode" id="data" placeholder="Enter Pincode" required>
				<br><br>

				<label> Address : </label>
				<br>
				<textarea rows="4" cols="50" name="address" id="data" placeholder="Your Address" required></textarea>
				<br><br>


		<input type="submit" name="submit" value="Submit" id="submit" style="border: 2px solid red;">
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
			
			$fname = $_POST['fname'];
			$lname = $_POST['lname'];

			$pass = $_POST['pass'];
			$email = $_POST['email'];
			$contact = $_POST['contact'];
			$address = $_POST['address'];

			$gender = $_POST['gender'];


			$age = $_POST['age'];
			$pincode = $_POST['pincode'];

			$sql = "insert into customer(email,password,address,contact,pincode,age,firstname,lastname,gender)values('$email' , '$pass' , '$address' , '$contact' , '$pincode' , '$age' , '$fname' , '$lname' , '$gender')";
			mysqli_query($con , $sql);
	?>
	</br></br>
	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">Registered successfully ! &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
			<button type="button" onclick="window.location.href='login.php'" style="font-weight: 2px; font-size: 15px; background: #009688;"><span></span>Login to continue...</button></p>
		</div>
	</section>
	</br></br>


	<?php

		}
	
	?>



	<?php
		include 'footer.php';
	?>

</body>
</html>
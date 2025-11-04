<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>
<html>
<head>
	<title>Admin</title>
</head>
<body>
	<?php
		include 'adminheader.php';
	?>
	</br>
	
	<!------------------------------------Add new customer----------------------------------------->
<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: black; border: 1px solid black; padding: 15px; color: white;'>
	<h2>ADD NEW CUSTOMER</h2>
</tr></td>

	
				<form action="" method="post"  id="feedback">
<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

				<label>First Name : </label>
				
				<input type="text" name="fname" id="data" placeholder="Enter First Name" style="font-size: 15px;" required>
				
</tr></td>
<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

				<label>Last Name : </label>
				
				<input type="text" name="lname" id="data" placeholder="Enter Last Name" style="font-size: 15px;" required>
				
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

		<label> Contact Number : </label>
				
		<input type="number" name="contact" id="data" placeholder="Enter Contact Number" style="font-size: 15px;" required>
		
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

		<label> Email : </label>
				
		<input type="email" name="email" id="data" placeholder="Enter valid Email" style="font-size: 15px;" required>
		
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

		<label> Password : </label>
				
		<input type="password" name="pass" id="data" placeholder="Password" style="font-size: 15px;" required>
		
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

				<label>Gender : </label>
				
				&nbsp;
				<input type="radio" name="gender" id="male" value="male" required>
				&nbsp;&nbsp;&nbsp;				
				<label>Male </label>
				&nbsp;&nbsp;&nbsp;&nbsp;
				<input type="radio" name="gender" id="female" value="female" required>
				&nbsp;&nbsp;&nbsp;			
				<label>Female </label>
				
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

				<label> Age : </label>
				
				<input type="number" name="age" id="data" placeholder="Enter Age" style="font-size: 15px;" required>
				
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>

				<label> Pincode : </label>
				
				<input type="number" name="pincode" id="data" placeholder="Enter Pincode" style="font-size: 15px;" required>
				
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>


				<label> Address : </label>
				
				<textarea rows="4" cols="50" name="address" id="data" placeholder="Your Address" style="font-size: 15px;" required></textarea>
				
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="submit" name="submit" value="Submit" id="submit" style="border: 2px solid red; margin: auto;">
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
	
	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">Customer added successfully ! &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
		</div>
	</section>
	</br></br>


	<?php
		}
	
	?>


	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">View all customers &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
			<button type="button" onclick="window.location.href='viewcustomers.php'" style="font-weight: 2px; font-size: 15px; background: #009688;"><span></span>CUSTOMERS</button></p>
		</div>
	</section>
	<br/><br/>

<?php
	}
	else
	{
		header('location: index.php');
	}
?>
	<?php
		include '../footer.php';
	?>
</body>
</html>
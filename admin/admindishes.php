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
	
	<!------------------------------------Add new dish----------------------------------------->
<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: black; border: 1px solid black; padding: 15px; color: white;'>	
	<h2>ADD NEW DISH</h2>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
	
	<form action="upload.php" method="post" enctype="multipart/form-data">
		Dish name : <input type="text" name="dname" required>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Type : <input type="text" name="type" required>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Price : <input type="number" name="price" required>
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
				
		Dish Image : <input type="file" name="file" required/><br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<input type="submit" name="submit" value="Submit" id="submit" style="border: 2px solid red; margin: auto;"/>
</tr></td>
</table>
	</form>

	<br/><br/>
	
	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">View all dishes &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
			<button type="button" onclick="window.location.href='viewdishes.php'" style="font-weight: 2px; font-size: 15px; background: #009688;"><span></span>DISHES</button></p>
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
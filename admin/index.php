<!DOCTYPE html>
<?php
	session_start();
?>
<html>
<head>
	<title>Bake Paradise</title>
	<link rel="stylesheet" href="../style_2.css">
	<link rel="stylesheet" href="../style_1.css">
	

	<style>
		body
		{	
			background: #dde6ed url("../images/14.jpeg")repeat-y !important;
		}
	</style>


</head>
<body>

	
	</br></br></br></br></br></br>
<table cellpadding="5" cellspacing="0" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 0px !important; font-size: 25px;">
<tr><td style='background: black; border: 1px solid black; padding: 15px; color: white;'>
	<h2>ADMIN</h2>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>	
	<form action="" method="post">
		Username : <input type="text" name="fname">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>	
		Password : <input type="password" name="pass">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;	
		<input type="submit" name="submit" value="Submit" id="submit" style="border: 2px solid red; margin: auto;">
</tr></td>
</table>
	</form>
	<br/><br/>

<?php
	if(isset($_POST['submit']))
	{
		include("config.php");
		$fname = $_POST['fname'];
		$pass = $_POST['pass'];
		$sql = "select * from admin where name = '$fname' and password = '$pass'";
		$result = mysqli_query($con , $sql);	
		$count = mysqli_num_rows($result);
		if($count>0)
		{
			//session_start();
			$_SESSION['fname']=$fname;
			$_SESSION['pass']=$pass;
			header('location:view.php');
		}
		else
		{
			echo "Invalid User";
		}
	}
?>
</body>
</html>
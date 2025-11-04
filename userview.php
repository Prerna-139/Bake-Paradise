<?php
	session_start();

	if(isset($_SESSION['email']) && isset($_SESSION['password']))
	{
?>
		

<html>
<head>
	<title>Customer</title>

	<style>
		body
		{	
			background: #dde6ed url("images/14.jpeg")repeat-y !important;
		}
		h1
		{
			align: center !important;
		}	

	</style>

</head>
<body>
	
	<?php
		include 'customerheader.php';
	?>

	<p><h1 align="center" style="color: RGB(255,128,128);">Welcome : <?php echo $_SESSION['email']; ?></h1></p>
	<hr></br>
	<h1 align="center" style="font-size: 170px; color: #f85070"> &nbsp;&nbsp;&nbsp; THE BAKE &nbsp;&nbsp;&nbsp; PARADISE </h1>
	</br></br>

	<!----------------------------------------------------------------------------->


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
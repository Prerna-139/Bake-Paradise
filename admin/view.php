<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>
<html>
<head>
	<title>Admin</title>

	<style>
		body
		{	
			background: #dde6ed url("../images/14.jpeg")repeat-y !important;
		}
	</style>
</head>
<body>
	<?php
		include 'adminheader.php';
	?>
	
	<p><h1 align="center" style="color: #009688;">Welcome : <?php echo $_SESSION['fname']; ?></h1></p>
	<hr>
	

	<!----------------------------------------------------------------------------->
	</br>
	<h1 align="center" style="font-size: 170px; color: #f85070"> &nbsp;&nbsp;&nbsp; THE BAKE &nbsp;&nbsp;&nbsp; PARADISE </h1>
	</br></br>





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

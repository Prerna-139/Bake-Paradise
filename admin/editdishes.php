<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>


<?php
	include("config.php");
	$id = $_GET['id'];
	$sql = "select * from dishes where dish_id = '$id' ";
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
	<h1 align="center" style="color: #009688;">EDIT DISH</h1>
	</br>

<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 20px !important; font-size: 25px;">
<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
	<form action="" method="post">
		Dish ID : <input type="number" name="dish_id" value="<?php echo $row['dish_id']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Dish name : <input type="text" name="dname" value="<?php echo $row['dish_name']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Type : <input type="text" name="type" value="<?php echo $row['dish_type']; ?>">
		<br/>
</tr></td>

<tr><td style='background: #009688; border: 1px solid black; padding: 15px; color: white;'>
		Price : <input type="number" name="price" value="<?php echo $row['dish_price']; ?>">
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

			$dish_id = $_POST['dish_id'];
			$dname = $_POST['dname'];
			$price = $_POST['price'];
			$type = $_POST['type'];
			$sql = "update dishes SET dish_id = '$dish_id' , dish_name = '$dname' , dish_price = '$price' , dish_type = '$type' where dish_id = '$id' ";
			mysqli_query($con , $sql);
			echo "Record updated";	
			header('location:viewdishes.php');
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
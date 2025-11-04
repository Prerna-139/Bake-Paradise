<?php
	session_start();

	if(isset($_SESSION['fname']) && isset($_SESSION['pass']))
	{
		
?>

<?php
	include("config.php");
	include("adminheader.php");
	$dname = $_POST['dname'];
			$type = $_POST['type'];
			$price = $_POST['price'];
	
	if( ( ($_FILES["file"]["type"] == "image/gif")
	      || ($_FILES["file"]["type"] == "image/jpeg")
	      || ($_FILES["file"]["type"] == "image/jpg")
	      || ($_FILES["file"]["type"] == "image/pjpeg")
	      || ($_FILES["file"]["type"] == "image/x-png")
	      || ($_FILES["file"]["type"] == "image/png")
	    )	
	      && ($_FILES["file"]["size"] < 999999999900000000000000000000)
	  )
	{
		echo "Upload: " . $_FILES["file"]["name"] . "<br/>";
		echo "Type: " . $_FILES["file"]["type"] . "<br/>";
		echo "Size: " . ($_FILES["file"]["size"] / 1024) . "kb<br/>";
		echo "Temp file: " . $_FILES["file"]["tmp_name"] . "<br/>";


		if($_FILES["file"]["error"] > 0)
		{
			echo "Return Code: " . $_FILES["file"]["error"] . "<br/>";
		}
		else
		{
			$path="upload/".$_FILES["file"]["name"];
			if(file_exists("upload/".$_FILES["file"]["name"]))
			{
				echo $_FILES["file"]["name"] . "already exists. ";
				echo "<br/>";
			}
			else
			{
				move_uploaded_file($_FILES["file"]["tmp_name"],$path);
				echo "Stored in: " . "upload/" . $_FILES["file"]["name"];

				$sql = "insert into dishes(dish_name,dish_type,dish_price,dish_image)values('$dname' , '$type' , '$price' , '$path')";

				
				mysqli_query($con, $sql);
				echo "<br/>Saved in database";
	?>

	<br/><br/>
	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">Dish added successfully ! &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</p>
		</div>
	</section>
	</br></br>


	<?php
			}
		}
	

	}
		
?>
<html>
<body>	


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
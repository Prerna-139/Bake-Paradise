<?php
	session_start();

	if(isset($_SESSION['email']) && isset($_SESSION['password']))
	{
?>

<?php
	include("config.php");

	include 'customerheader.php';
	

	$sql="select * from dishes";
	$result=mysqli_query($con,$sql);


			$results_per_page = 5;
			$number_of_result = mysqli_num_rows($result);
			$number_of_page = ceil ($number_of_result / $results_per_page);
			if(!isset($_GET['page']))
			{
				$page = 1;
			}
			else
			{	
				$page = $_GET['page'];
			}
			$next = $page+1;
			$previous = $page-1;
			$page_first_result = ($page-1) * $results_per_page;
			$sql = "Select * from dishes LIMIT " . $page_first_result . ',' . $results_per_page;
			$result = mysqli_query($con,$sql);


?>
<br/>
	<table cellpadding="5" cellspacing="15" style="background: #009688; border: 2px solid black; align: center; margin: auto; padding: 10px !important;">
		<tr>	<th style='background: #009688; border: 2px solid black; padding: 10px; color: white;'><h2 align="center">ID</h2></th>
			<th style='background: #009688; border: 2px solid black; padding: 10px; color: white;'><h2 align="center">IMAGE</h2></th>
			<th style='background: #009688; border: 2px solid black; padding: 10px; color: white;'><h2 align="center">NAME</h2></th>
			<th style='background: #009688; border: 2px solid black; padding: 10px; color: white;'><h2 align="center">TYPE</h2></th>
			<th style='background: #009688; border: 2px solid black; padding: 10px; color: white;'><h2 align="center">PRICE</h2></th>
			<th style='background: #009688; border: 2px solid black; padding: 10px; color: white;'><h2 align="center">ORDER</h2></th>
		</tr>

<?php
	
	print "<tr>";
	while($row=mysqli_fetch_array($result))
	{

		echo "<td style='background: black; border: 2px solid black; padding: 10px; color: white;'>";
		echo "<br/> <h2>";
		echo $row['dish_id'];
		echo "</h2><br/> </td>";

		echo "<td style='background: black; border: 2px solid black; padding: 10px; color: white;'>";
		echo "<br/><img src='admin/".$row['dish_image']."' alt='' width=300 height=300/> <br/><br/>";
		echo "</td>";

		echo "<td style='background: black; border: 2px solid black; padding: 10px; color: white;'>";
		echo "<br/> <h2>";
		echo $row['dish_name'];
		echo "</h2> </td>";
		
		echo "<td style='background: black; border: 2px solid black; padding: 10px; color: white;'>";
		echo "<br/> <h2>";
		echo $row['dish_type'];
		echo "</h2> </td>";

		echo "<td style='background: black; border: 2px solid black; padding: 10px; color: white;'>";
		echo "<br/> <h2>";
		echo $row['dish_price'];
		echo "</h2> </td>";


		
		echo "<td style='background: black; border: 2px solid black; padding: 10px; color: white;'>";
		echo "<a href = orderdishes.php?id=$row[dish_id]><h2> Order </h2></a>";
		echo "</td>";

		echo "</tr>";
		echo "<tr>";
		
		
	}
?>
	</table>
	 <br/><br/>



<?php
		if($page>1)
		{
			echo "<a href=customerdishes.php?page=$previous style='font-size: 30px;'>previous  </a>&nbsp;&nbsp; ";
		}
		for($i=1; $i<= $number_of_page; $i++)
		{
			echo '<a href = "customerdishes.php?page=' . $i . '" style="font-size: 30px;">' . $i . '</a>&nbsp;&nbsp; ';
		}
		if($page<$number_of_page)
		{
			echo "<a href=customerdishes.php?page=$next style='font-size: 30px;'>next </a>&nbsp;&nbsp; ";
		}
		mysqli_close($con);
?>

<br/><br/>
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

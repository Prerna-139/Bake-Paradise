	<?php
		include 'header.php';
	?>
</br>
<?php
	include("config.php");
	$sql="select * from dishes";
	$result=mysqli_query($con,$sql);


			$results_per_page = 6;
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
	<table id="table1" style="border: 2px solid black;" cellpadding="5px" cellspacing="15px" align="center">
<?php
	$count = 1;
	print "<tr>";
	while($row=mysqli_fetch_array($result))
	{
		echo "<td>";
		echo "<img src='admin/".$row['dish_image']."' alt='' width=450 height=450/> <br/>";
		echo "</td>";
		if($count%3==0)
		{
			echo "</tr>";
			echo "<tr>";
		}
		$count++;
	}
?>
	</table>
	</br>


<?php
		if($page>1)
		{
			echo "<a href=images.php?page=$previous style='font-size: 30px;'> previous </a>&nbsp;&nbsp;";
		}
		for($i=1; $i<= $number_of_page; $i++)
		{
			echo '<a href = "images.php?page=' . $i . '" style="font-size: 30px;">' . $i . '</a>&nbsp;&nbsp;';
		}
		if($page<$number_of_page)
		{
			echo "<a href=images.php?page=$next style='font-size: 30px;'> next </a>&nbsp;&nbsp;";
		}
		mysqli_close($con);
?>

	</br>	
	</br>



	<?php
		include 'footer.php';
	?>
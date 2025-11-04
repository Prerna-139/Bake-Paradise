<!DOCTYPE html>
<html>
<head>
	<title>Bake Paradise</title>
	<link rel="stylesheet" href="style.css">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css">
	<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.min.js"></script>
	<!-- OWL CAROUSEL CSS -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.css">

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.3/css/fontawesome.min.css" integrity="sha384-wESLQ85D6gbsF459vf1CiZ2+rr+CsxRY0RpiF1tLlQpDnAgg6rwdsUF1+Ics2bni" crossorigin="anonymous">
	
	<link rel="stylesheet" href="style_2.css">
	<link rel="stylesheet" href="style_1.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js"></script>
	<script>
		$(document).ready(function(){
			$('.owl-slider').owlCarousel({
			    margin:10,
			    nav:false,
			    items: 1,
			    autoplay: true,
			    loop: true, 
			    startPosition: 0,	
			    dots: false	
			})    
		});
	</script>

	<style>
		body
		{	
			background-color: #c4e3ef;
		}
	</style>

</head>
<body>
	<!--Banner area starts-->
				<div id="slider-area">
					<div id="slider-area1">
						<div class="owl-slider owl-carousel owl-theme" id="slider">
							<div class="slide" "owlnavigation1">
								<img alt="" class="owlnavigation owlnavigation1"/>		
							</div>
							<div class="slide">			
								<img alt="" class="owlnavigation owlnavigation2"/>			
							</div>
							<div class="slide">			
								<img alt="" class="owlnavigation owlnavigation3"/>
			
							</div>
						</div>
					</div>			
					<div id="slider-area2">
						<div class="content">
							<h1>THE BAKE PARADISE</h1><br>
							<p>We offer Best Quality  products and services in an affordable price.</p>
							<div>
								<button type="button" onclick="window.location.href='register.php'"><span></span>Register</button>
								&nbsp;&nbsp;
								<button type="button" onclick="window.location.href='login.php'"><span></span>Login</button>
							</div>
						</div>
					</div>
					<div id="navigation-area">
						<div class="navigationbar2">
							<a href="index.php"><img src="images/Bake_Paradise.gif" class="logoimage"></a>
							<ul>
								<li><a href="index.php">Home</a></li>
								<li><a href="about.php">About</a></li>
								<li><a href="login.php">Login</a></li>
								<li><a href="register.php">Register</a></li>
								<li><a href="dishes.php">Menu</a></li>
								<li><a href="feedback.php">Feedback</a></li>
								<li><a href="images.php">Images</a></li>
								<li><a href="contact.php">Contact</a></li>
							</ul>
						</div>

					</div>
				</div>
		<!--Banner area ends-->

	<br/>





	<!-------------------------------------------Dishes-------------------------------------------->
	<br/>
	<br/>
	<h1 align="center" style="color: #c4e3ef;">The Bake Paradise</h1><br>	







	<!-----------------------------Our Services------------------------------->
	<section id="services">
	<div class="container">
		<h1>Our Services</h1>
		<div class="row services">
			<div class="col-md-3 text-center">
				<div class="icons">
				<i class="fa fa-check-square-o" aria-hidden="true"></i>
				</div>
				<h3>Affordable </br> Prices</h3>
				<p>We offer you the best food in an  <br>affordable price.</p>
			</div>
			<div class="col-md-3 text-center">
				<div class="icons">
				<i class="fa fa-check-square-o" aria-hidden="true"></i>
				</div>
				<h3>Good Quality </br> Food</h3>
				<p>We provide good quality and healthy  <br>food for you.</p>
			</div>
			<div class="col-md-3 text-center">
				<div class="icons">
				<i class="fa fa-check-square-o" aria-hidden="true"></i>
				</div>
				<h3>Cash On </br> Delivery</h3>
				<p>We provide cash on </br> delivery facility.</p>
			</div>
			<div class="col-md-3 text-center">
				<div class="icons">
				<i class="fa fa-check-square-o" aria-hidden="true"></i>
				</div>
				<h3>Free Home </br>Delivery</h3>
				<p>You will pay for food only and <br>need not worry about delivery charges.</p>
			</div><br>
		</div>
	</div>
	</section>
	<br/><br/><br/><br/>






	<!-------------------------------------------Dishes-------------------------------------------->
	<div class="owl-slider1 owl-carousel owl-theme" id="slider">
		<div class="slide">
			<img src="admin/upload/Chocolate cake.jpg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Chocolate Cake</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/Black forest cake.jpg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Black Forest Cake</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/trufflecake.jfif" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Truffle Cake</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/4.-butter-scotch-cake.jpeg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Butter-Scotch Cake</h1>
		</div>

         </div>


	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">CAKES &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
			<button type="button" onclick="window.location.href='dishes.php'" style="font-weight: 2px; font-size: 15px; background: #009688;"><span></span>View More</button></p>
		</div>
	</section>


	<br/><br/><br/><br/><br/>


	<div class="owl-slider1 owl-carousel owl-theme" id="slider">
		<div class="slide">
			<img src="admin/upload/peanutbutter-cookies.jpeg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Peanut-Butter Cookies</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/thumbprint-cookies.jpeg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Thumbprint Cookies</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/vanilla_sandwich-cookies.jpeg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Vanilla Sandwich Cookies</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/co2.jpeg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Choco-Chip Cookies</h1>
		</div>
	</div>


	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">COOKIES &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
			<button type="button" onclick="window.location.href='dishes.php'" style="font-weight: 2px; font-size: 15px; background: #009688;"><span></span>View More</button></p>
		</div>
	</section>


	<br/><br/><br/><br/><br/>


	<div class="owl-slider1 owl-carousel owl-theme" id="slider">
		<div class="slide">
			<img src="admin/upload/choco hazelnut pastry.jfif" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Choco Hazelnut Pastry</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/biscoff pastry.jfif" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Biscoff Pastry</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/oatmeal raisin muffins.jfif" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Oatmeal Raisin Muffins</h1>
		</div>
                <div class="slide">
			<img src="admin/upload/iconic pastry.jfif" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Iconic Pastry</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/Pumpkin-Cream-Cheese-Muffins-1.jpeg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Pumpkin Cream Cheese Muffins</h1>
		</div>
	</div>


	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">PASTRIES AND MUFFINS &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
			<button type="button" onclick="window.location.href='dishes.php'" style="font-weight: 2px; font-size: 15px; background: #009688;"><span></span>View More</button></p>
		</div>
	</section>


	<br/><br/><br/><br/><br/>

	<div class="owl-slider1 owl-carousel owl-theme" id="slider">
		<div class="slide">
			<img src="admin/upload/Chocolate shake.jpg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Chocolate Shake</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/Mix fruit juice.jpg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Mixed Fruit Juice</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/Oreo shake.jpg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Oreo Shake</h1>
		</div>
		<div class="slide">
			<img src="admin/upload/Orange juice.jpg" width="400px" height="400px" style="border: 2px solid black;">
			<h1 align="center">Orange Juice</h1>
		</div>
	</div>


	<section id="footer">
		<div class="container text-center">
			<p style="font-weight: 30px; font-size: 25px;">DRINKS &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
			<button type="button" onclick="window.location.href='dishes.php'" style="font-weight: 2px; font-size: 15px; background: #009688;"><span></span>View More</button></p>
		</div>
	</section>


	<br/><br/><br/><br/><br/>


	
	<!-- SCRIPT Files -->
	<!-- jQuery -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.js"></script>
	<!-- Owl.js -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js"></script>
	<script>
		$(document).ready(function(){
			$('.owl-slider1').owlCarousel({
			    margin:20,
			    nav:false,
			    items: 3,
			    autoplay: true,
			    loop: true, 
			    startPosition: 0
			})
		});
	</script>





















	<!-----------------------------Feedback------------------------------->
	<div class="div1">
	<div class="main"><br><br>
		<div class="feedback">
			<h2>Send Feedback</h2>
			<form id="feedback" method="post" action="">
				<label>Name : </label>
				<br>
				<input type="text" name="name" id="data" placeholder="Enter Name">
				<br><br>
				<label> Contact Number : </label>
				<br>
				<input type="number" name="contact" id="data" placeholder="Enter Contact Number">
				<br><br>
				<label> Email : </label>
				<br>
				<input type="email" name="email" id="data" placeholder="Enter valid Email">
				<br><br>
				<label> Message : </label>
				<br>
				<textarea rows="4" cols="50" name="message" id="data" placeholder="Your message"></textarea>
				<br><br>
				<input type="submit" value="Submit" name="submit" id="submit" style="border: 2px solid red;">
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
			echo "Connected Successfully"; 
			$name = $_POST['name'];
			$contact = $_POST['contact'];
			$email = $_POST['email'];
			$message = $_POST['message'];
			$sql = "insert into feedback(name,contact,email,message)values('$name' , '$contact' , '$email' , '$message')";
			mysqli_query($con , $sql);
			echo "Feedback Record Inserted";

		}
	?>


	</br></br>



	<!---------------------------------Contact--------------------------------->
	<section id="contact">
	<div class="container"> 
		<h1 align="center">Contact Details</h1><br>
		<div class="row">
			<div class="col-md-6  contact-info"> 
				<br>
				<div class="detail"><b>Address:</b> <i class="fa fa-map-marker"></i> XYZ , Amritsar , India
				</div>
				<div class="detail"><b>Contact Number:</b> <i class="fa fa-phone"></i> 9876543210
				</div>
				<div class="detail"><b>Email:</b> <i class="fa fa-envelope-o"></i> TheBakeParadise@gmail.com
				</div>
				<div class="detail"><b>Get Social:</b>
					<a href="#"><i class="fa fa-facebook"></i></a>
					<a href="#"><i class="fa fa-whatsapp"></i></a>
					<a href="#"><i class="fa fa-twitter"></i></a>
					<a href="#"><i class="fa fa-instagram"></i></a>
				</div>
			</div>
			
			<div class="col-md-6 imglogo"> <br>
				<img src="images/contact.jpg" height="300px" width="600px" style="border: 2px solid white;">
			</div>
		</div><br>
	</div>
	</section>











	
	<?php
		include 'footer.php';
	?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login</title>
	<?php
	include("assets/fontlinks.php")
	?>
	<?php
	include("assets/csslinks.php")
	?>
</head>

<body>
	<?php
	include("conn.php");
	session_start();
	if (isset($_SESSION["role"])) {
		
		include("assets/loginnavbar.php");
	} else {
		
		include("assets/navbar.php");
	}
	?>


	<section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg-1.jpg');" data-stellar-background-ratio="0.5">
		<div class="overlay"></div>
		<div class="container">
			<div class="row no-gutters slider-text js-fullheight align-items-end justify-content-center">
				<div class="col-md-9 ftco-animate pb-5 text-center">
					<h2 class="mb-0 bread">login</h2>
					<p class="breadcrumbs"><span class="mr-2"><a href="index.php">Home <i class="ion-ios-arrow-round-forward"></i></a></span> <span>Login <i class="ion-ios-arrow-round-forward"></i></span></p>
				</div>
			</div>
		</div>
	</section>

	<section class="ftco-section ftco-booking bg-light mt-5">
		<div class="container ftco-relative">
			<div class="row justify-content-center pb-3">
				<div class="col-md-10 heading-section text-center ftco-animate">

					<h2 class="mb-4">Login</h2>

				</div>
			</div>
			<h3 class="vr">Call Us: 012-3456-7890</h3>
			<div class="row justify-content-center">
				<div class="col-md-10 ftco-animate">
					<form action="logincode.php" method="POST" class="appointment-form">
						<div class="row">
							<div class="col-sm-6 mx-auto">
								<div class="form-group">
									<input type="text" class="form-control" name="email" id="appointment_name" placeholder="Enter Your Email">
								</div>
							</div>
						</div>
						<div class="row ">
							<div class="col-sm-6 mx-auto">
								<div class="form-group">
									<input type="password" name="password" class="form-control" id="appointment_email" placeholder="Enter Your Password">
								</div>
							</div>
						</div>

						<div class="form-group">
							<input type="submit" value="Log In" class="btn btn-primary" name="loginbtn">
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>



	<?php
	include("assets/footer.php")
	?>
	<?php
	include("assets/looder.php")
	?>
	<?php
	include("assets/jslinks.php")
	?>



</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGN IN</title>
	<style>
		.hide{
			display: none;
		}
	</style>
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
            <h2 class="mb-0 bread">Sign In</h2>
            <p class="breadcrumbs"><span class="mr-2"><a href="index.php">Home <i class="ion-ios-arrow-round-forward"></i></a></span> <span>Sign In <i class="ion-ios-arrow-round-forward"></i></span></p>
          </div>
        </div>
      </div>
    </section>







    
<section class="ftco-section ftco-booking bg-light mt-5">
		<div class="container ftco-relative">
			<div class="row justify-content-center pb-3">
				<div class="col-md-10 heading-section text-center ftco-animate">
					
					<h2 class="mb-4">Sign In Form</h2>
					
				</div>
			</div>
			<h3 class="vr">Call Us: 012-3456-7890</h3>
			<div class="row justify-content-center">
				<div class="col-md-10 ftco-animate">
					<form action="signincode.php" method="POST" class="appointment-form">
						<div class="row">
							<div class="col-sm-6">
								<div class="form-group">
									<input type="text" class="form-control" id="appointment_name" placeholder="Enter Your Name" name="name" required>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="form-group">
									<input type="text" class="form-control" id="appointment_email" placeholder="Enter Your Email" name="email" required>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="form-group">
									<input type="date" class="form-control " placeholder="Date Of Birth" name="dateofbirth" required>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="form-group">
									<div class="select-wrap">
										<div class="icon"><span class="ion-ios-arrow-down"></span></div>
										<select name="role" id="role" class="form-control required">
											<option value="-1" disabled selected>Select Your Role</option>
											<option value="Stuff">Stuff</option>
											<option value="Customer">Customer</option>
											
										</select>
									</div>
								</div>
							</div>
								<div id="category_field" class="col-sm-6 hide">
								<div class="form-group">
									<div class="select-wrap">
										<div class="icon"><span class="ion-ios-arrow-down"></span></div>
										<select name="category" id="" class="form-control required">
											<option value="-1" disabled selected>Select Your Category</option>
											<option value="Professional Makeup">Professional Makeup</option>
											<option value="Manicure Pedicure">Manicure Pedicure</option>
											<option value="Body Treatment">Body Treatment</option>
											<option value="Haircut &amp; Coloring">Haircut &amp; Coloring</option>
										</select>
									</div>
								</div>
							</div>
							
							<div class="col-sm-6">
								<div class="form-group">
									<input type="text" class="form-control" id="appointment_name" placeholder="Enter Your User Name" name="username" required>
								</div>
							</div>
							
							<div class="col-sm-6 mx-auto">
								<div class="form-group">
									<input type="password" class="form-control" id="appointment_name" placeholder="Enter Your Password" name="password" required>
								</div>
							</div>
							
						</div>
						<div class="form-group">
							<input type="submit" id="btn" value="Sign In" name="signinbtn" class="btn btn-primary">
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>


</script> -->

<?php 
    include("assets/footer.php")
    ?>
    <?php
	include("assets/looder.php");
	?>	
    <?php 
    include("assets/jslinks.php")
    ?>
	<script>
document.addEventListener("DOMContentLoaded", function () {
    const roleSelect = document.getElementById("role");
    const categoryField = document.getElementById("category_field");
    const form = document.querySelector(".appointment-form");

    // Show/hide category field based on role
    roleSelect.addEventListener("change", function () {
        if (this.value === "Stuff") {
            categoryField.classList.remove("hide");
        } else {
            categoryField.classList.add("hide");
        }
    });

    // Form submission validation
    form.addEventListener("submit", function (e) {
        const roleValue = roleSelect.value;
        const categorySelect = categoryField.querySelector("select");
        
        if (roleValue === "-1" || !roleValue) {
            alert("Please select your role.");
            e.preventDefault();
            return;
        }

        if (roleValue === "Stuff") {
            const categoryValue = categorySelect.value;
            if (categoryValue === "-1" || !categoryValue) {
                alert("Please select your category.");
                e.preventDefault();
                return;
            }
        }
    });
});
</script>

</body>
</html>
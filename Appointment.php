<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Appointment Booking</title>
</head>

<body>
	<section class="ftco-section ftco-booking bg-light">
		<div class="container ftco-relative">
			<div class="row justify-content-center pb-3">
				<div class="col-md-10 heading-section text-center ftco-animate">
					<span class="subheading">Booking</span>
					<h2 class="mb-4">Make an Appointment</h2>
					<p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>
				</div>
			</div>
			<h3 class="vr">Call Us: 012-3456-7890</h3>
			<div class="row justify-content-center">
				<div class="col-md-10 ftco-animate">
					<form action="appointmentcode.php" method="POST" class="appointment-form">
						<div class="row">
							<div class="col-sm-6">
								<div class="form-group">
									<div class="select-wrap">
										<div class="icon"><span class="ion-ios-arrow-down"></span></div>
										<select name="service" id="service_select" class="form-control" required>
											<option value="">Select Service</option>
											<option value="Professional Makeup">Professional Makeup</option>
											<option value="Manicure Pedicure">Manicure Pedicure</option>
											<option value="Body Treatment">Body Treatment</option>
											<option value="Haircut & Coloring">Haircut & Coloring</option>
										</select>
									</div>
								</div>
							</div>

							<?php
							include("conn.php");
							$query = "SELECT * FROM stuff";
							$run = mysqli_query($conn, $query);
							$row = mysqli_num_rows($run);
							if ($row != 0) {
							?>
								<div class="col-sm-6" id="artist-container">
									<div class="form-group">
										<select name="artist" id="makeup_artist" class="form-control" required>
											<option value="">Select your artist</option>
											<?php
											while ($data = mysqli_fetch_assoc($run)) {
												echo "<option value='{$data['name']}'>{$data['name']}</option>";
											}
											?>
										</select>
									</div>
								</div>
							<?php } ?>

							<div class="col-sm-6">
								<div class="form-group">
									<input type="date" name="dated" class="form-control appointment_date" min="2025-07-30" >
								</div>
							</div>

							<div class="col-sm-6">
								<div class="form-group">
									<input type="text" name="time" class="form-control appointment_time" placeholder="Time" required>
								</div>
							</div>

							<div class="col-sm-6 mx-auto">
								<div class="form-group">
									<input type="text" name="phoneno" class="form-control" id="phone" placeholder="Phone" required>
								</div>
							</div>
						</div>

						<div class="form-group">
							<input type="submit" name="appointment" value="Make an Appointment" class="btn btn-primary">
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>

	<?php
	// Fetch all artists and their categories for the JavaScript dropdown filter
	include("conn.php");
	$query = "SELECT name, category FROM stuff";
	$run = mysqli_query($conn, $query);
	$artists = [];
	while ($row = mysqli_fetch_assoc($run)) {
		$artists[] = $row;
	}
	?>

	<script>
		const artists = <?php echo json_encode($artists); ?>;

		const serviceSelect = document.getElementById('service_select');
		const artistSelect = document.getElementById('makeup_artist');

		serviceSelect.addEventListener('change', function () {
			const selectedService = this.value;

			// Clear previous options
			artistSelect.innerHTML = '<option value="">Select your artist</option>';

			// Filter artists by selected category
			const filtered = artists.filter(artist => artist.category === selectedService);

			// Populate artist dropdown
			filtered.forEach(artist => {
				const option = document.createElement('option');
				option.value = artist.name;
				option.textContent = artist.name;
				artistSelect.appendChild(option);
			});

			// Disable if no matches
			artistSelect.disabled = filtered.length === 0;
		});
	</script>
</body>

</html>

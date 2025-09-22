<?php
session_start()
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <?php
    include("headllinks.php");
    ?>
</head>

<body>
    <div class="layer"></div>
    <!-- ! Body -->
    <a class="skip-link sr-only" href="#skip-target">Skip to content</a>
    <div class="page-flex">
        <?php
        include("aside.php");
        ?>
        <div class="main-wrapper">
            <?php
            include("navbar.php");
            ?>
            <?php
            // include('conn.php');
            $id = $_GET['id'];
            $email = $_GET['email'];
            $service = $_GET['service'];
            $artist = $_GET['artist'];
            $date = $_GET['date'];
            $formattedDate = date('Y-m-d', strtotime($date));
            $time = $_GET['time'];
            $phoneno = $_GET['phoneno'];
            // print_r($id ." ". $name ." ". $email ." ". $address ." ". $city) ;
            ?>

            

               <div class="container py-5">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6">
                            <div class="card shadow">
                                <div class="card-body">
                                    <h3 class="text-center mb-4">Update Customer Profile</h3>
                                    <form method="POST">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <div class="mb-3 " >
                                            <label for="name" class="form-label">EMAIL</label>
                                            	<input  type="text " value="<?php echo $email ?>" class="form-control" id="appointment_email" placeholder="Enter Your Email" name="email" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label">SERVICE</label>
                                           <select  name="service" id="service_select" class="form-control">
												<option value="<?php echo $service ?>"><?php echo $service ?></option>
												<option value="Professional Makeup">Professional Makeup</option>
												<option value="Manicure Pedicure">Manicure Pedicure</option>
												<option value="Body Treatment">Body Treatment</option>
												<option value="Haircut & Coloring">Haircut & Coloring</option>
											</select>
                                        </div>

                                        
                                            <?php
								// include("conn.php");
								$query = "select * from stuff";
								$run = mysqli_query($conn, $query);
								$row = mysqli_num_rows($run);
								if ($row != 0) {
								?>
                                <div class="mb-3">
                                            <label for="dob" class="form-label">BARBER</label>
                                            <select name="artist" id="makeup_artist" class="form-control">
												<option value='<?php echo $artist ?>'><?php echo $artist ?> </option>
											<?php
											while ($data = mysqli_fetch_assoc($run)) {
												echo "
											
											<option value='$data[name]'>$data[name]</option>
											";
											}
										}
											?>

											</select>
                                        </div>




                                        <div class="mb-3">
                                            <label  class="form-label">DATE</label>
                                            <input value="<?php echo $formattedDate; ?>" type="date" name="dated" class="form-control appointment_date" placeholder="Date">



                                        </div>

                                        <div class="mb-3">
                                            <label  class="form-label">TIME</label>
                                            <input type="text" value="<?php echo $time; ?>" name="time" class="form-control appointment_time" placeholder="Time">

                                        </div>
                                        <div class="mb-3">
                                            <label  class="form-label">PHONE NO</label>
                                            <input type="text" value="<?php echo $phoneno; ?>" name="phoneno" class="form-control appointment_time" placeholder="Phone Number">

                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" name="editbtn" class="btn btn-primary">Update Appointment</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                <?php

                if (isset($_POST['editbtn'])) {
                    $id = $_POST['id'];
            // $email = $_POST['email'];
            $service = $_POST['service'];
            $artist = $_POST['artist'];
            $date = $_POST['date'];
            $formattedDate = date('Y-m-d', strtotime($date));
            $time = $_POST['time'];
            $phoneno = $_POST['phoneno'];
                    $query = "update appointment set  service ='$service', artist = '$artist',date ='$formattedDate',time ='$time',phoneno = '$phoneno' where id = '$id' ";
                    $run = mysqli_query(mysql: $conn, query: $query);
                    if ($run) {
                        echo "
               <script>
        alert('data update succussfully')
        window.location.href='appointmentdata.php'
        
    </script>
            ";
                    } else {
                        echo "
             <script>
        alert('data not update ')
        window.location.href='appointmentdata.php'
    </script>
            ";
                    }
                }

                ?>
   
                <!-- <?php
                include("footer.php");
                ?> -->
        </div>
    </div>
    <?php
    include("jslinks.php")
    ?>
 <?php
		// include("conn.php");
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

			serviceSelect.addEventListener('change', function() {
				const selectedService = this.value;

				// Clear previous options, except default
				artistSelect.innerHTML = '<option value="-1">Select your artist</option>';

				// Filter artists matching selected service category
				const filtered = artists.filter(artist => artist.category === selectedService);

				// Populate artist dropdown with filtered artists
				filtered.forEach(artist => {
					const option = document.createElement('option');
					option.value = artist.name;
					option.textContent = artist.name;
					artistSelect.appendChild(option);
				});

				// Disable artist select if no matching artists
				artistSelect.disabled = filtered.length === 0;
			});
		</script>
</body>

</html>
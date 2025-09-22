<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
  <style>
    .feedback-button {
      position: fixed;
      right: 0;
      bottom: 0;
      margin: 20px;
      padding: 12px 20px;
      background-color: #007bff;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 4px 0 0 4px;
      cursor: pointer;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      transition: background-color 0.3s ease;
      z-index: 1000;
    }
    .feedback-button:hover {
      background-color: #0056b3;
    }

    .feedback-form {
      display: none;
      position: fixed;
      right: 20px;
      bottom: 80px;
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
      z-index: 1001;
      width: 300px;
    }

    .feedback-form textarea {
      resize: none;
    }
  </style>
<body>
<?php
include("conn.php");
// session_start();

?>
	<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
		<div class="container">
			<a class="navbar-brand" href="index.php"><span class="flaticon-scissors-in-a-hair-salon-badge"></span>Haircare</a>
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
				<span class="oi oi-menu"></span> Menu
			</button>

			<div class="collapse navbar-collapse" id="ftco-nav">
				<ul class="navbar-nav ml-auto">
					<li class="nav-item "><a href="index.php" class="nav-link">Home</a></li>
					<li class="nav-item"><a href="services.php" class="nav-link">Services</a></li>
					<li class="nav-item"><a href="gallery.php" class="nav-link">Gallery</a></li>
					<li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
					<li class="nav-item"><a href="blog.php" class="nav-link">Blog</a></li>
					<li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
					<li class="nav-item"><a href="" class="nav-link">wellcom<?php echo " ". $_SESSION["name"]?></a></li>
				</ul>
				<a href="logout.php" class="btn btn-primary btn-outline-primary text-white px-4 py-2" style="border-radius: 20px;">logout</a>
				<h4 class="text-light m-4"></h4>
				
			</div>
		</div>
	</nav>
	  <button class="feedback-button" onclick="toggleFeedback()">Feedback</button>

<!-- Feedback Form -->
<div class="feedback-form" id="feedbackForm">
  <form method="POST">
    <h5 class="text-center mb-3">Feedback</h5>
    <input type="text" name="name" class="form-control mb-2" placeholder="Your Name" required>
    <input type="email" name="email" class="form-control mb-2" placeholder="Your Email" required>
    <select name="rating" class="form-control mb-2" required>
      <option value="">Rating</option>
      <option value="5">5 - Excellent</option>
      <option value="4">4 - Very Good</option>
      <option value="3">3 - Good</option>
      <option value="2">2 - Fair</option>
      <option value="1">1 - Poor</option>
    </select>
    <textarea name="comments" class="form-control mb-2" rows="3" placeholder="Your Comments" required></textarea>
    <button type="submit" name="submitbtn" class="btn btn-primary btn-block">Submit</button>
  </form>
</div>

<!-- JavaScript -->
<script>
function toggleFeedback() {
  const form = document.getElementById("feedbackForm");
  form.style.display = form.style.display === "block" ? "none" : "block";
}
</script>

<?php
// PHPMailer setup
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

if (isset($_POST['submitbtn'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $rating = $_POST['rating'];
  $comments = $_POST['comments'];

  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'faizajunaid445@gmail.com'; // your Gmail
    $mail->Password   = 'vwoi utqd napg ssdc';      // app-specific password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->setFrom($email, $name);
    $mail->addAddress('faizajunaid445@gmail.com', 'Feedback');

    $mail->isHTML(true);
    $mail->Subject = 'New Feedback Received';
    $mail->Body    = "
      <strong>Name:</strong> $name<br>
      <strong>Email:</strong> $email<br>
      <strong>Rating:</strong> $rating<br>
      <strong>Comments:</strong><br>$comments
    ";

    $mail->send();
    echo "<script>alert('Feedback sent successfully!');</script>";
  } catch (Exception $e) {
    echo "<script>alert('Error sending feedback: {$mail->ErrorInfo}');</script>";
  }
}
?>
	<!-- END nav -->
</body>

</html>
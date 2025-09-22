<?php
include("conn.php");
session_start();
if(isset($_POST["appointment"])){
    $email =  $_SESSION["email"];
    $service = $_POST["service"];
    $artist = $_POST["artist"];
    $date = $_POST["dated"];
    $time = $_POST["time"];
    $phoneno = $_POST["phoneno"];

    $query = "insert into appointment (email,service,artist,date,time,phoneno) values ('$email','$service','$artist','$date','$time','$phoneno')";
    $run = mysqli_query($conn,$query);
    if($run){
        echo "
        <script>
          alert('Your Appointment is Fixed,Update You Later')
          window.location.href='index.php'
        </script>
        ";
    }else{
         echo "
        <script>
          alert('error')
          window.location.href='index.php'
        </script>
        ";
    }
}
?>
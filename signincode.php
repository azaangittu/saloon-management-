<?php
include("conn.php");

if(isset($_POST["signinbtn"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $dateofbirth = $_POST["dateofbirth"];
    $role = strtolower(trim($_POST["role"]));
    $category = $_POST["category"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    if($role == "stuff") {
        $query = "INSERT INTO stuff (name, email, dateofbirth, role, category, username, password) 
                  VALUES ('$name', '$email', '$dateofbirth', '$role', '$category', '$username', '$password')";
    } else {
        $query = "INSERT INTO customer (name, email, dateofbirth, role, username, password) 
                  VALUES ('$name', '$email', '$dateofbirth', '$role', '$username', '$password')";
    }

    $run = mysqli_query($conn, $query);

    if($run){
        echo "
        <script>
        alert('Account created successfully');
        window.location.href='login.php';
        </script>";
    } else {
        echo "
        <script>
        alert('Account not created');
        </script>";
    }
}
?>
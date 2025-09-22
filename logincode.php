
	<?php
    include("conn.php");
    session_start();
   

if (isset($_SESSION["email"])) {
    if ($_SESSION["role"] === "admin") {
        header("Location: admin/index.php");
        exit();
    } else {
        header("Location: index.php");
        exit();
    }
}


    ?>
<?php

if (isset($_POST['loginbtn'])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Check in all tables (admin, stuff, customer)
    $tables = ['admin', 'stuff', 'customer'];
    $userFound = false;
    foreach ($tables as $table) {
        $query = "SELECT * FROM $table WHERE email = '$email' AND password = '$password'";
        $run = mysqli_query($conn, $query);
        if (mysqli_num_rows($run) > 0) {
            $data = mysqli_fetch_assoc($run);
            $_SESSION["role"] = $data["role"];
            $_SESSION["name"] = $data["username"];
            $_SESSION["admin"] = $data["name"];
            $_SESSION["email"] = $email;


            // Redirect based on role
        session_start();

if (isset($_SESSION["email"])) {
    if ($_SESSION["role"] === "admin") {
        header("Location: admin/index.php");
        exit();
    } else if($_SESSION["role"] === "stuff") {
        session_destroy();
        echo"
        <script>
        alert('stuff panel coming soon')
        window.location.href='login.php'
        </script/>
        ";
       
    }else{
        header('location:index.php');
    }
}

        }
    }

    // If no match found
    echo "
    <script>
        alert('Email or password does not match');
        window.location.href='login.php';
    </script>
    ";
}
?>

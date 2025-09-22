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
            include('../conn.php');
            $id = $_GET['id'];
            $name = $_GET['name'];
            $email = $_GET['email'];
            $dateofbirth = $_GET['dob'];
            $category = $_GET['category'];
            $username = $_GET['username'];
            $password = $_GET['password'];
            // print_r($id ." ". $name ." ". $email ." ". $address ." ". $city) ;
            ?>

            <body class="bg-light">

                <div class="container py-5">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6">
                            <div class="card shadow">
                                <div class="card-body">
                                    <h3 class="text-center mb-4">Update Customer Profile</h3>
                                    <form method="POST">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Full Name</label>
                                            <input type="text" class="form-control" id="name" value="<?php echo $name; ?>" name="name" />
                                        </div>

                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email Address</label>
                                            <input type="email" class="form-control" value="<?php echo $email; ?>" id="email" name="email" />
                                        </div>

                                        <div class="mb-3">
                                            <label for="dob" class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control" id="dob" name="dob" value="<?php echo $dateofbirth; ?>" />
                                        </div>




                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" value="<?php echo $username; ?>" id="username" name="username" />
                                        </div>

                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" id="password" value="<?php echo $password; ?>" name="password" />
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" name="editbtn" class="btn btn-primary">Update Profile</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php

                if (isset($_POST['editbtn'])) {
                    $id = $_POST['id'];
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $dateofbirth = $_POST['dob'];
                    $dateofbirth = $_POST[''];
                    $username = $_POST['username'];
                    $password = $_POST['password'];
                    $query = "update customer set name = '$name', email ='$email', dateofbirth = '$dateofbirth',username ='$username',password ='$password' where id = '$id' ";
                    $run = mysqli_query(mysql: $conn, query: $query);
                    if ($run) {
                        echo "
               <script>
        alert('data update succussfully')
        window.location.href='customerdata.php'
        
    </script>
            ";
                    } else {
                        echo "
             <script>
        alert('data not update ')
        window.location.href='customerdata.php'
    </script>
            ";
                    }
                }

                ?>

                <?php
                include("footer.php");
                ?>
        </div>
    </div>
    <?php
    include("jslinks.php")
    ?>
</body>

</html>
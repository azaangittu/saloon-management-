 <?php
    include('../conn.php');
    $id = $_GET['id'];
    // echo $id;
    $query = "delete from appointment where id = '$id' ";
    $run = mysqli_query(mysql: $conn, query: $query);
    if ($run) {
        echo "
        <script>
    alert('data delete succussfully') 
        window.location.href='appointmentdata.php'
    </script>
        ";
    } else {
        echo "
        <script>
    alert('data not delete ') 
        window.location.href='appointmentdata.php'
    </script>
        ";
    }


    ?>

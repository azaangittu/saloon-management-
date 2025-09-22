 <?php
    include('../conn.php');
    $id = $_GET['id'];
    // echo $id;
    $query = "delete from stuff where id = '$id' ";
    $run = mysqli_query(mysql: $conn, query: $query);
    if ($run) {
        echo "
        <script>
    alert('data delete succussfully') 
        window.location.href='stuffdata.php'
    </script>
        ";
    } else {
        echo "
        <script>
    alert('data not delete ') 
        window.location.href='stuffdata.php'
    </script>
        ";
    }


    ?>

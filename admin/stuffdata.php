<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <?php
  include("headllinks.php")
  ?>

</head>

<body>
  <a class="skip-link sr-only" href="#skip-target">Skip to content</a>
  <div class="page-flex">
    <?php
    session_start();
    include("aside.php");
    ?>

    <div class="main-wrapper">
      <?php
      include("navbar.php");
      ?>
      <?php
      include("../conn.php");
      $query = "select * from stuff";
      $run = mysqli_query($conn, $query);
      $row = mysqli_num_rows($run);
      if ($row != 0) {
      ?>
        <div class="container my-5 ">
          <div class="table-responsive">
            <h3 class="text-center text-secondary pb-5">All Staff Data(deleted && update)</h3>
            <table class="table table-bordered table-striped table-hover text-center">
              <thead class="table-dark ">
                <tr>
                  <th>ID</th>
                  <th>NAME</th>
                  <th>EMAIL</th>
                  <th>DATE OF BIRTH</th>
                  <th>ROLE</th>
                  <th>CATEGORY</th>
                  <th>USER NAME</th>
                  <th>PASSWORD</th>
                  <th>ACTION</th>
                </tr>
              </thead>
              <tbody>
               
          

        <?php
        include("footer.php");
        ?>
    </div>
  </div>

<?php
        while ($data = mysqli_fetch_assoc($run)) {
          echo "
          
           <tr>
                  <td>$data[id]</td>
                  <td>$data[name]</td>
                  <td>$data[email]</td>
                  <td>$data[dateofbirth]</td>
                  <td>$data[role]</td>
                  <td>$data[category]</td>
                  <td>$data[username]</td>
                  <td>$data[password]</td>
                  <td >
                  
                  <a href='sdatadelete.php?id=$data[id]' class='btn btn-primary btn-sm w-30  me-2 '> DELETE</a>
                  <a href='sdataupdate.php?id=$data[id]&&name=$data[name]&&email=$data[email]&&dob=$data[dateofbirth]&&category=$data[category]&&username=$data[username]&&password=$data[password]' class='btn btn-primary btn-sm w-30 '> UPADTE</a>
                 
                  </td>
                </tr>
          
          ";
        }
      }
?>
      <!-- Add more rows as needed -->
              </tbody>
            </table>
          </div>
        </div>


<?php
include("jslinks.php")
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
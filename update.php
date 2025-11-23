<?php
include('conn.php');
$id=$_GET['id'];
$select=mysqli_query($conn,"SELECT * FROM employee WHERE id=$id");
while($row=mysqli_fetch_array($select)){
    ?>
    <center>
    <div class="form">
    <form action="" method="POST">
        id <input type="hidden" name ="id"><br><br>
     <label for=""><b>Enter firstname</b></label><br><br>
     <input type="text" name="first" value="<?php echo $row['first'];?>" placeholder="Enter firstname"><br><br>
     <label for=""><b>Enter Lastname</b></label><br><br>
     <input type="text" name="lastname" value="<?php echo $row['lastname'];?>" placeholder="Enter lastname"><br><br>
     <label for=""><b>Enter date</b></label><br><br>
     <input type="date" name="emp_date" value="<?php echo $row['emp_date'];?>" placeholder="Enter date"><br><br>
     <label for="">Enter salary</label><br><br>
     <input type="number" name="salary" value="<?php echo $row['salary'];?>"><br><br>
     <button type="submit" class="button" name="sub"><b>UPDATE</b></button>
    </form>
    </center>
    </div>
    <?php
    if(isset($_POST['sub'])){
    $a=$_POST['first'];
    $b=$_POST['lastname'];
    $e=$_POST['emp_date'];
    $f=$_POST['salary'];
    $update=mysqli_query($conn,"UPDATE employee SET first='$a',lastname='$b',emp_date='$e',salary= $f WHERE id=$id");
    if($update){
     echo"<script>
     alert('well updated successfull');
     window.location.href='display.php';
      </script>";
    }else{
     echo"<script>
     alert('please there is no account registered');
     window.location.href='display.php';
     </script>";  
    }
}
}
?>
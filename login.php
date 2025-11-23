<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>
        <h1 style="color: rgb(24, 119, 242);"><font size="12"><b>facebook</b></font></h1>
    <div class="form">
     <p><font size="5"> Login to Facebook</font></p>
     <form action="" method="post"><br><br>
     <input type="email" name="email" placeholder="Email address or phone number"><br><br>
     <input type="password" name="password" placeholder="Password"><br><br>
     <!-- <input type="password" name="confirm" placeholder="Confirm"><br><br> -->
     <button type="submit" name="sub" class="btn"><center><b>Log in</b></center></button>
     </form>
     <p ><a href="forgot.php" style="color: rgb(24, 119, 242); text-decoration:none;"> forgot account?</a>. <a href="signup.php" style="color: rgb(24, 119, 242); text-decoration:none;">sign up for facebook</a> </p>
    </div>
    </center>
</body>
</html>
<style>
    .form{
        background-color: white;
        box-shadow:1px 2px 2px grey;
        width:9cm;
        height:10cm;
        margin-top:0.5cm;
    }
   .btn{
    cursor: pointer;
    color: white;
    background-color: rgb(24, 119, 242);
    width: 8cm;
    height: 1cm;
    border-radius: 0.2cm;
    border: 1px solid #ddd;
}
input{
  background-color: white;
    width: 8cm;
    height: 1cm;
    border-radius: 0.2cm; 
    border: 1px solid #ddd; 
}
</style>
<?php
include('conn.php');
if(isset($_POST['sub'])){
  $a=$_POST['email'];
    $b=$_POST['password'];
   // $c=$_POST['confirm'];
    $select=mysqli_query($conn,"SELECT * FROM user WHERE email='$a' AND password='$b' ");
    if(mysqli_num_rows($select)>0){
        $_SESSION['email']=$a;
        $_SESSION['password']=$b;
        // if($b!=$c){
        //     echo"password mis match";
        // }
        echo"
        <script>
        alert('Welcome to Facebook');
        window.location.href='home.php';
        </script>
        ";
    }else{
         echo"
        <script>
        alert('Invalid credentials');
        window.location.href='signup.php';
        </script>
        ";
    }
}
?>
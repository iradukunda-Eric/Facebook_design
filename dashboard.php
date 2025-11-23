<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="header">
    <h1><font><b><br>&nbsp; EMPLOYEE MANAGEMENT</b></font></h1>
     <button class="btn"><b><font size='5'> <a href="admin.php" style="text-decoration:none; color:white;">Admin</a> </font></b></button>
     &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
     <button class="btn"><b><font size='5'> <a href="account.php" style="text-decoration:none;color:white;">Accountant</a></font></b></button>
     &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
     <button class="btn"><b><font size='5'><a href="aboutus.php" style="text-decoration:none;color:white;"> About us</a></font></b></button>
    </div>
     <div class="body">
      <?php
      include('conn.php');
      session_start();
      if(isset($_SESSION['email'])){
        echo"You are logged in as email:".$_SESSION['email'];
      }else{
        echo"session not created";
      }
      ?>
     </div>
     <div class="footer">
    <h1>&copy;2025</h1>
    </div>
</body>
</html>
<style>
.header{
    background-color: rgb(73, 73, 233);
    height: 3cm;
    width: 100%;
    margin-top:-1cm;
    box-shadow: 5px 4px 5px rgba(74, 76, 77, 1);
    
}
.btn{
 background-color: rgba(160, 160, 180, 1);
    height: 1.5cm;
    width: 4cm;
    box-shadow: 1px 1px 1px rgba(242, 6, 69, 1); 
    margin-top:-1.4cm;
    margin-right:0.3cm;
    justify-content: space-between;
    float:right;
    color:white;
}
.btn:hover{
    background-color: rgba(236, 236, 242, 1);
    border-radius:0.5cm;
    box-shadow: 1px 1px 1px rgba(8, 8, 8, 1); 
    color:black;
}
.h{
float:left;
margin-top:0.2cm;
}
.footer{
    background-color:whitesmoke;
    margin-top:10cm;
    width:100%;
}
</style>
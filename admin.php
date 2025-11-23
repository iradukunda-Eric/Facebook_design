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
     &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
     <button class="btn"><b><font size='5'> <a href="insert.php" style="text-decoration:none;color:white;">+Add new</a></font></b></button>
     &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
     <button class="btn"><b><font size='5'><a href="update.php" style="text-decoration:none;color:white;"> Edit</a></font></b></button>
     &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
     <button class="btn"><b><font size='5'><a href="delete.php" style="text-decoration:none;color:white;"> -Remove</a></font></b></button>
     &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
     <button class="btn"><b><font size='5'><a href="display.php" style="text-decoration:none;color:white;"> View status</a></font></b></button>
    </div>
    <div class="footer">
        <button class="btn"><b><font size='5'><a href="logout.php" style="text-decoration:none;color:white;"> Logout</a></font></b></button>
    </div>
    </div>
</body>
</html>
<style>
.header{
    background-color: rgb(73, 73, 233);
    height: 3cm;
    width: 100%;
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
     border-radius:0.5cm;
}
.btn:hover{
    background-color: rgba(13, 9, 249, 1);
    border-radius:0.5cm;
    box-shadow: 1px 1px 1px rgba(8, 8, 8, 1); 
    color:black;
}
.h{
float:left;
margin-top:0.2cm;
}
.footer{
    background-color:lightslategrey;
    margin-top:11.1cm;
    width: 100%;
    height: 1.5cm;
    border-radius:none;
}
</style>
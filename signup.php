<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facebook Sign Up</title>

    <style>
        body {
            background: #f0f2f5;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #1877f2;
            padding: 15px 20px;
            display: flex;
            justify-content: start;
            align-items: center;
        }

        .header h1 {
            color: white;
            font-size: 40px;
            margin: 0;
        }

        .container {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 40px;
        }

        .signup-box {
            background: #fff;
            width: 430px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .signup-box h2 {
            margin: 0;
            font-size: 30px;
        }

        .signup-box p {
            margin: 5px 0 20px 0;
            font-size: 15px;
            color: gray;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd0d5;
            border-radius: 6px;
            margin-bottom: 12px;
            font-size: 15px;
        }

        .name-fields {
            display: flex;
            gap: 10px;
        }

        .name-fields input {
            flex: 1;
        }

        .dob-title, .gender-title {
            color: gray;
            margin-top: 10px;
            margin-bottom: 5px;
            font-size: 14px;
        }

        select {
            width: 32%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccd0d5;
            font-size: 15px;
        }

        .gender-box {
            display: flex;
            gap: 10px;
        }

        .gender-item {
            flex: 1;
            border: 1px solid #ccd0d5;
            border-radius: 6px;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .signup-btn {
            width: 100%;
            padding: 12px;
            background: #42b72a;
            border: none;
            color: white;
            font-size: 18px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }

        .signup-btn:hover {
            background: #36a420;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .footer a {
            text-decoration: none;
            color: #1877f2;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>facebook</h1>
</div>

<!-- PAGE CONTENT -->
<div class="container">
    <div class="signup-box">
        <h2>Create an account</h2>
        <p>It's quick and easy.</p>

        <form action="" method="POST">
            <!-- Names -->
            <div class="name-fields">
                <input type="text" placeholder="First name" name="firstname">
                <input type="text" placeholder="Surname" name="lastname">
            </div>

            <!-- Email or mobile -->
            <input type="text" placeholder="Mobile number or email address" name="email">

            <!-- Password -->
            <input type="password" placeholder="New password" name="password">

            <!-- Date of Birth -->
            <div class="dob-title">Date of birth</div>
            <div style="display: flex; gap: 10px;">
                <select name="day">
                    <option>Day</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                </select>

                <select name="month">
                    <option >Month</option>
                    <option value="Jan">Jan</option>
                    <option value="Feb">Feb</option>
                    <option value="Mar">Mar</option>
                </select>

                <select name="year">
                    <option >Year</option>
                    <option value="2000">2000</option>
                    <option value="2001">2001</option>
                    <option value="2002">2002</option>
                </select>
            </div>

            <!-- Gender -->
            <div class="gender-title">Gender</div>
            <div class="gender-box">
                <label class="gender-item">Female
                    <input type="radio" name="gender" value="Female">
                </label>

                <label class="gender-item">Male
                    <input type="radio" name="gender" value="Male">
                </label>

                <label class="gender-item">Custom
                    <input type="radio" name="gender" value="Custom">
                </label>
            </div>

           <p>
            People who use our service may have uploaded your contact information to Facebook. Learn more.
<br><br>
By clicking Sign Up, you agree to our Terms, Privacy Policy and Cookies Policy. You may receive SMS notifications from us and can opt out at any time.
           </p>
            <button type="submit" class="signup-btn" name="sub">Sign Up</button>
        </form>

        <div class="footer">
            <a href="login.php">Already have an account?</a>
        </div>
    </div>
</div>

</body>
</html>
<?php
include('conn.php');
if(isset($_POST['sub'])){
    $a=$_POST['firstname'];
    $b=$_POST['lastname'];
    $c=$_POST['email'];
     $h=$_POST['password'];
    $d=$_POST['day'];
    $e=$_POST['month'];
    $f=$_POST['year'];
    $g=$_POST['gender'];
    $insert=mysqli_query($conn,"INSERT INTO user VALUES('','$a','$b','$c','$h','$d','$e','$f','$g')");
    if($insert){
        echo"
        <script>
        alert('well registered');
        window.location.href='login.php';
        </script>
        ";
    }else{
        echo"
        <script>
        alert('Not well');
        window.location.href='signup.php';
        </script>
        "; 
    }
   
}
?>

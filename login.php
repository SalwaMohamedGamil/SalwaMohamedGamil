<?php

    session_start();
    if (isset($_POST['submit'])) {
        include "connect.php";
        $nationalid= $_POST['nationalid'];
        $password= $_POST['password'];

        $sql= "SELECT * FROM `patient` WHERE NationalID= '$nationalid' AND password='$password' ";
        $query = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($query);
        $res = mysqli_num_rows($query);
        if ($res > 0) {

            if (is_array($row)){
                $_SESSION['NationalID']= $row['NationalID'];
                $_SESSION['Name']=$row['Name'];
                $_SESSION['Phone']=$row['Phone'];
                $_SESSION['email']=$row['email'];
                $_SESSION['Password']=$row['Password'];
                $_SESSION['BirthDate']=$row['BirthDate'];
                $_SESSION['Address']=$row['Address'];
                $_SESSION['Tall']=$row['Tall'];
                $_SESSION['Weight']=$row['Weight'];
                $_SESSION['AboutMe']=$row['AboutMe'];
                $_SESSION['BloodType']=$row['BloodType'];
                $_SESSION['Picture']=$row['Picture'];
                $_SESSION['Gender']=$row['Gender'];
                header("Location: index.php");
            }
        }else{
            echo "please create new user first";
        }
    }
?>







<!DOCTYPE html>
<html>
<head>
  <title>Login Form</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
</head>
<body>
  <div class="container">
    <div class="row px-3">
      <div class="col-lg-10 col-xl-9 card flex-row mx-auto px-0">
        <div class="img-left d-none d-md-flex"></div>

        <div class="card-body">
          <h4 class="title text-center mt-4">
            Login into account
          </h4> 
          <form class="form-box px-3" action="" method="post">
            <div class="form-input">
              <span><i class="bi bi-fingerprint"></i></span>
              <input type="text" name="nationalid" placeholder="National ID" tabindex="10" required>
            </div>
            <div class="form-input">
              <span><i class="fa fa-key"></i></span>
              <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="mb-3">
              <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="cb1" name="">
                <label class="custom-control-label" for="cb1">Remember me</label>
              </div>
            </div>

            <div class="mb-3">
              <button type="submit" name="submit" class="btn btn-block text-uppercase">
                Login
              </button>
            </div>

            <div class="text-right">
              <a href="#" class="forget-link">
                Forget Password?
              </a>
            </div>

           

                 <hr class="my-4">

            <div class="text-center mb-2">
              Don't have an account?
              <a href="register.php" class="register-link">
                Register here
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
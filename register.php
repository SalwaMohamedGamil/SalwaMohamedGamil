<?php

    session_start();
    if (isset($_POST['submit'])) {
        include "connect.php";
        $name= $_POST['name'];
        $email= $_POST['email'];
        $password= $_POST['password'];
        $phone= $_POST['phone'];
        $address= $_POST['address'];
        $nationalid= $_POST['nationalid'];
        $tall= $_POST['tall'];
        $weight= $_POST['weight'];
        $birthdate= $_POST['birthdate'];
        $about= $_POST['about'];
        $picture= $_POST['picture'];
        $gender= $_POST['gender'];
        $blood= $_POST['blood'];

        $sql= "INSERT INTO `patient`(`NationalID`, `Name`, `Phone`, `Email`, `Password`, `BrithDate`, `Address`, `Tall`, `Weight`, `AboutMe`, `BloodType`, `Picture`, `Gender`) 
        VALUES ('$nationalid','$name','$phone','$email','$password','$birthdate','$address','$tall','$weight','$about','$blood','$picture','$gender')";

        $query = mysqli_query($conn, $sql);
        if ($query) {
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
        }else{
            echo "Please make sure you have entered all the data";
        }
    }
?>






<!DOCTYPE html>
<!-- Created By CodingLab - www.codinglabweb.com -->
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8">
  <title> Responsive Registration Form | CodingLab </title>
  <link rel="stylesheet" href="styleregister.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
  <div class="container">
    <div class="title">Registration</div>
    <div class="content">
      <form action="" method="post">
        <div class="user-details">
          <div class="input-box">
            <span class="details"> Name</span>
            <input type="text" name="name" placeholder="Enter your name" required>
          </div>
          <div class="input-box">
            <span class="details">Email</span>
            <input type="text" name="email" placeholder="Enter your email" required>
          </div>
          <div class="input-box">
            <span class="details">Phone Number</span>
            <input type="text" name="phone" placeholder="Enter your number" required>
          </div>
          <div class="input-box">
            <span class="details">Address</span>
            <input type="text" name="address" placeholder="Enter your Address" required>
          </div>
          <div class="input-box">
            <span class="details">Password</span>
            <input type="text" name="password" placeholder="Enter your password" required>
          </div>
          <div class="input-box">
            <span class="details">National ID</span>
            <input type="text" name="nationalid" placeholder="Enter your National ID" required>
          </div>
          <div class="input-box">
            <span class="details">tall</span>
            <input type="text" name="tall" placeholder="Enter your length" required>
          </div>
          <div class="input-box">
            <span class="details">weight</span>
            <input type="text" name="weight" placeholder="Enter your weight" required>
          </div>
          <div class="input-box">
            <span class="details">Birthday</span>
            <input type="date" name="birthdate" placeholder="Enter your Birthday" required>
          </div>
          <div class="input-box">
            <span class="details">About Me</span>
            <input type="text" name="about" placeholder="Enter nfo About You" required>
          </div>
          <div class="input-box">
            <span class="details">Picture</span>
            <input type="file" name="picture" placeholder="Enter your picture" required>
          </div>
        </div>
        <div class="gender-details">
          <input type="radio" name="gender" id="dot-1">
          <input type="radio" name="gender" id="dot-2">
          <span class="gender-title">Gender</span>
          <div class="category">
            <label for="dot-1">
              <span class="dot one"></span>
              <span class="gender">Male</span>
            </label>
            <label for="dot-2">
              <span class="dot two"></span>
              <span class="gender">Female</span>
            </label>

          </div>
          <div class="gender-details">
            <input type="radio" name="blood" id="blood-1">
            <input type="radio" name="blood" id="blood-2">
            <input type="radio" name="blood" id="blood-3">
            <input type="radio" name="blood" id="blood-4">
            <input type="radio" name="blood" id="blood-5">
            <input type="radio" name="blood" id="blood-6">
            <input type="radio" name="blood" id="blood-7">
            <input type="radio" name="blood" id="blood-8">
            <span class="gender-title">bloodtype</span>
            <div class="category">
              <label for="blood-1">
                <span class="dot one"></span>
                <span class="gender">A+</span>
              </label>
              <label for="blood-2">
                <span class="dot two"></span>
                <span class="gender">A-</span>
              </label>

              <label for="blood-3">
                <span class="dot three"></span>
                <span class="gender">B+</span>
              </label>
              <label for="blood-4">
                <span class="dot four"></span>
                <span class="gender">B-</span>
              </label>
              <label for="blood-5">
                <span class="dot five"></span>
                <span class="gender">AB+</span>
              </label>
              <label for="blood-6">
                <span class="dot six"></span>
                <span class="gender">AB-</span>
              </label>
              <label for="blood-7">
                <span class="dot seven"></span>
                <span class="gender">O+</span>
              </label>
              <label for="blood-8">
                <span class="dot eight"></span>
                <span class="gender">O-</span>
              </label>
            </div>
          </div>
          <!--''''''''''''''''''''''''''''''''''''''''''''''''''''''''''''''''''-->


          <div class="button">
            <input type="submit" name="submit" value="Register">
          </div>
      </form>
    </div>
  </div>

</body>

</html>
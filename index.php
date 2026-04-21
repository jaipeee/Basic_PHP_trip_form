<?php
if(isset($_POST["name"])){
   $server = "localhost";
   $username = "root";
   $password = "";

   $con = mysqli_connect($server, $username, $password);

   if(!$con){
    die("database connection failed" . mysqli_connect_error());
   }

   $Name = $_POST['name'];
   $Age = $_POST['age'];
   $Gender = $_POST['gender'];
   $Email = $_POST['email'];
   $Phone = $_POST['phone'];
   $Desc = $_POST['desc'];

    $sql = "INSERT INTO `trip`.`trip` (`name`, `age`, `gender`, `email`, `phone`, `date`, `desc`) VALUES ('$Name', '$Age', '$Gender', '$Email', '$Phone', current_timestamp(), '$Desc');";

   if($con->query($sql)==true){
    echo "Successfully";
   }else{
    echo "Error: $sql <br> $con->error";
   }
   $con->close();

}

?> 

<!DOCTYPE html>
<html lang="en">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Trip</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h3>Kedarnath Adventure Registration</h3>
        <p>Join us for an unforgettable journey to the Himalayas</p>

        <form  action="index.php" method="post">
            <input required type="text" name="name" id="name" placeholder="Enter your Name">            
            <input required type="text" name="age" id="age" placeholder="Enter your age">            
            <input required type="text" name="gender" id="Gender" placeholder="Enter your Gender">            
            <input required type="email" name="email" id="email" placeholder="Enter your email">            
            <input required type="tel" name="phone" id="phone" placeholder="Enter your phone number">   
            <textarea name="desc" id="desc" placeholder="Tell us something about yourself"></textarea>
            <button id="btn" disabled>Submit</button>
        </form> 

</div>
<script src="script.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1 style=""> Login Form </h1>
<h4 style=""> Welcome to APCAS! </h4> 
<p style=""> Please login your school account and password.</p> <br>

 <form method = "POST">
    <label> Email</label> <br>
   <input type ="email" name="email" required> <br>
    <label> Password</label> <br>
    <input type ="password" name="password" required> <br>
    <button type="submit" name="submit"> Submit </button>

</form>

<?php
$message="";

if (isset ($_POST['submit'])){

        $email = $_POST['email'];
        $password = $_POST ['password'];

        $passwordValid=
            str_contains($password, "!") ||
            str_contains($password, "@") ||
            str_contains($password, "#");
            
   if ($passwordValid) 
    {
           $message= "<p style='color:green;'> STRONG PASSWORD. </p>";
    }
    
    else{ 
           $message= "<p style='color:red;'> Please include special characters (!, @, #) </p>";
    }
    //echo the $message
     echo $message; 
    }
    ?>

</body>
</html>
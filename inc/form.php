<?php

$firstname =     $_POST['firstname'];
$lastName =      $_POST['lastName'];
$email =          $_POST['email'];

$errors =[
    'firstnameError'=> '',
    'lastNameError'=> '',
    'emailError'=> '',

];

if (isset($_POST['submit'])){
 
 
 
$firstname =     mysqli_real_escape_string($conn,  $_POST['firstname']);   
$lastName =      mysqli_real_escape_string($conn,  $_POST['lastName']);   
$email =         mysqli_real_escape_string($conn,  $_POST['email']);   




 $sql =  "INSERT INTO users(firstname,lastName,email)  
 VALUES ('$firstname' ,'$lastName' , '$email')";

if(empty($firstname)){
    $errors['firstnameError'] = 'يرجي ادخال الاسم الاول';
 
 }elseif(empty($lastName)){
   $errors['lastNameError'] = 'يرجي ادخال الاسم الثاني';
 }elseif(empty($email)){
  $errors['emailError'] = 'يرجي ادخال الايميل';
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
  $errors['emailError'] = ' enter corect email'; 
}

else{

  if(mysqli_query($conn, $sql)){
  header('Locatiom: index.php');
}else{
  echo 'Error: ' . mysqli_error($conn);

}

 }
 
}



?>





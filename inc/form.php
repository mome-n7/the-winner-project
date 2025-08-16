<?php
$FristName=  $_POST["fristName"] ?? '';
$LastName= $_POST["LastName"] ?? '';
$email= $_POST["email"] ?? '';
$errors= [
   "FristNameError"=> "",
   "LastNameError" => "",
   "emailError" => "",

];

if (isset($_POST["submit"])){

  
     //echo $FristName. '' .$SecondName. '' .$email ;
    
             if(empty($FristName)){
               $errors["FristNameError"] = "Ftrist name is empty";
                

             }
             if(empty($LastName)){
               $errors["LastNameError"] = "Last name is empty";
              

             }
             if(empty($email)){
               $errors["emailError"] = "email is empty";
               

             }elseif(!filter_var($email , FILTER_VALIDATE_EMAIL)){
                echo "but a right email";
             }

             if(!array_filter($errors)){
                $FristName= mysqli_real_escape_string($conn ,$_POST["fristName"] ?? '') ;
              $LastName=  mysqli_real_escape_string($conn ,$_POST["LastName"] ?? '') ;
               $email=     mysqli_real_escape_string($conn ,$_POST["email"] ?? '') ;

                   $sql = "INSERT INTO users (fristName ,LastName ,email) 
             VALUES ('$FristName' , '$LastName', '$email') ";


               if(mysqli_query($conn , $sql)){
                    header('Location: '. $_SERVER['PHP_SELF']);
             }else{
                echo "Error" . mysqli_error($conn);
             }

             }
            

}
?>
<?php
ob_start(); //Start output buffering to prevent redrict errors
include 'components/connection.php';
session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    header("Location: home.php"); // Redirect if already logged in
    exit();
}

// Handle  login
if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);
    $pass = $_POST['pass'];
   
    // Check if email exists 
    $select_user = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $select_user->execute([$email]);
    $row = $select_user->fetch(PDO::FETCH_ASSOC);

   if($select_user->rowCount() > 0){
    // verify hashed password (assuming passwords are hashed in DataBase)
    if (password_verify($pass , $row['password'])){
          $_SESSION['user_id'] = $row['id'];
          $_SESSION['user_name'] = $row['name'];
          $_SESSION['user_email'] = $row['email'];
          header("Location: home.php"); 
          exit();
   }else{
    $message[] = 'incorrect password';
   }
} else{
   $message[] = 'Email not found!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 , maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>green tea - Login now</title>
    <style type="text/css">
    <?php include 'style.css' ; ?>
   </style>
</head>
<body>
     <div class="main-container">
           <section class="form-container">
            <!-- Display error messages -->
            <?php
           if (isset($message)) {
              foreach ($message as $msg) {
        echo '
        <div class="message">
            <span>'.$msg.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}
?>

               <div class="title">
                    <img src="images/green coffee img/green coffee img/img/download.png" >
                    <h1>Login now</h1>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Autem rem sequi cum debitis? Nulla placeat corporis fugiat qui, veniam quibusdam.</p>
               </div>

               <form action="login.php" method="post"> 
                     <div class="input-field">
                       <p>your email  <span>*</span> </p>
                       <input type="email" name="email" required placeholder="enter your email" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                     </div>

                     <div class="input-field">
                       <p>your password  <span>*</span> </p>
                       <input type="password" name="pass" required placeholder="enter your password" maxlength="50"  oninput="this.value = this.value.replace(/\s/g, '')">
                     </div>

                  <input type="submit" name="submit" value="Login now" class="btn" >
                    <p>do not  have an account? <a href="register.php">register now</a></p>
               </form>
           </section>
       </div>
</body>
</html>
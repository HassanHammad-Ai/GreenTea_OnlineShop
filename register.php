<?php
include 'components/connection.php';
session_start();

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = '';
}

// Register user
if (isset($_POST['submit'])) {
    $id = unique_id();
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);
    $pass = $_POST['pass'];
    $pass = filter_var($pass, FILTER_SANITIZE_STRING);
    $cpass = $_POST['cpass'];
    $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

    // Check if email exists (FIXED: removed single quotes around 'users')
    $select_user = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $select_user->execute([$email]);
    $row = $select_user->fetch(PDO::FETCH_ASSOC);

    if ($select_user->rowCount() > 0) {
        $message[] = 'Email already exists!';
        echo 'Email already exists!';
    } else {
        if ($pass != $cpass) {
            $message[] = 'Passwords do not match!';
            echo 'Passwords do not match!';
        } else {
            // Hash password before storing
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

            // Insert user (FIXED: removed single quotes around 'users')
            $insert_user = $conn->prepare("INSERT INTO users (id, name, email, password) VALUES (?, ?, ?, ?)");
            $insert_user->execute([$id, $name, $email, $hashed_pass]);

            // Log in the user after registration
            $select_user = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $select_user->execute([$email]);
            $row = $select_user->fetch(PDO::FETCH_ASSOC);

            if ($select_user->rowCount() > 0) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];
                header("Location: home.php"); // Redirect after registration
                exit();
            }
        }
    }
}
?>

<style type="text/css">
    <?php include 'style.css' ; ?>
</style>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 , maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>green tea - register now</title>
</head>
<body>
     <div class="main-container">
           <section class="form-container">
               <div class="title">
                    <img src="images/green coffee img/green coffee img/img/download.png" >
                    <h1>register now</h1>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Autem rem sequi cum debitis? Nulla placeat corporis fugiat qui, veniam quibusdam.</p>
               </div>
               <form action="" method="post"> 
            
                     <div class="input-field">
                       <p>your name  <span>*</span> </p>
                       <input type="text" name="name" required placeholder="enter your name without characters" maxlength="50">
                     </div>

                     <div class="input-field">
                       <p>your email  <span>*</span> </p>
                       <input type="email" name="email" required placeholder="enter your email" maxlength="50" oninput="this.value = this.value.replace(/\s/g, '')">
                     </div>

                     <div class="input-field">
                       <p>your password  <span>*</span> </p>
                       <input type="password" name="pass" required placeholder="enter your password" maxlength="50"  oninput="this.value = this.value.replace(/\s/g, '')">
                     </div>

                   <div class = "input-field">
                       <p>confirm password  <span>*</span> </p>
                       <input type="password" name="cpass" required placeholder="enter your password" maxlength="50"  oninput="this.value = this.value.replace(/\s/g, '')">
                     </div>

                  <input type="submit" name="submit" value="register now" class="btn" >
                    <p>already have an account? <a href="login.php">login now</a></p>
               </form>
           </section>
     </div>
</body>
</html>
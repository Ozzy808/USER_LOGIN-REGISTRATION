<?php

session_start();
$errors=[
    'login'=> $_SESSION['login_error']?? '',
    'register'=>$_SESSION['register_error']?? ''
];
$activeform=$_SESSION['active_form']?? 'login';

session_unset();
function showError($errors){
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}
function isactiveform($formName,$activeform){
    return $formName===$activeform ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Ozzy full-stack login and Register form with User & Admin page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
        <div class="container">
            <div class="form-box <?= isactiveform('login',$activeform); ?>" id ="login-form" >
                <form action="login_register.php"method="post">
                    <h2>Login</h2>
                    <?= showError($error['login']); ?>
                    <input type="username" name="username" placeholder="Username"required>
                    <input type="password" name="password" placeholder="Password"required>
                    <button type="submit" name="login">Login</button>
                    <p>Dont have an account? <a href="a">Register</a></p>
                </form>

        </div>
         <div class="form-box <?= isactiveform('register',$activeform); ?> " id ="register-form" >
                <form action="login_register.php"method="post">
                    <h2>Register</h2>
                    <?= showError($error['register']); ?>
                    <input type="text" name="name" placeholder="Name"required>
                    <input type="username" name="username" placeholder="Username"required>
                    <input type="password" name="password" placeholder="Password"required>
                    <select name="role"required>
                    <option value="">--Select Role--</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                    </select>
                    <button type="submit" name="register">Register</button>
                    <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
                </form>

        </div>
        <script src="Script.js"></script>
</body>
</html>
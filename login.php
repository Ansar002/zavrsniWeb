<?php
require ("konekcija.php");
session_start();

if(isset($_POST['login_submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    if(empty($username) || empty($password)){
        echo "<script>
                alert('Molimo unesite korisničko ime i lozinku');
              </script>";
    } else {
        $stmt = $conn->prepare("SELECT * FROM korisnici WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if($user && $password == $user['password']){
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit();
        } else {
            echo "<script>
                    alert('Pogrešno korisničko ime ili lozinka');
                  </script>";
        }
    }

}


?>
<!DOCTYPE html>
<html lang="me">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDiler</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div class="login-container">
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" id="loginForm">
        <h2>Login</h2>
        <div id="poruka" style="color:red; margin-bottom:10px;"></div>
        <div class="input">
            <label for="username">Username</label>
            <input type="text" id="username" name="username">
        </div>
        <div class="input">
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>
        <div class="buttons">
            <input type="submit" name="login_submit" value="Login">
            <a href="registracija.php"><button type="button">Create new account</button></a>
        </div>
    </form>
</div>
<script src="script.js"></script>
</body>
</html>

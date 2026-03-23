<?php
require ("konekcija.php");
session_start();

if(isset($_POST['submit'])){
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

        if($user){
            echo "<script>
                    alert('Korisničko ime već postoji');
                  </script>";
        } else {
            $stmt = $conn->prepare("INSERT INTO korisnici(username, password) VALUES(?, ?)");
            $stmt->bind_param('ss', $username, $password);
            if($stmt->execute()){
                echo "<script>
                        alert('Korisnik uspješno registrovan');
                         window.location.href = 'login.php';
                      </script>";
                exit();
            } else {
                echo "<script>
                        alert('Greška prilikom registracije');
                      </script>";
            }
        }

    }
}


?>

<!DOCTYPE html>
<html lang="me">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Registracija</title>
    <link rel="stylesheet" href="login.css" />
</head>
<body>
<div class="login-container">
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" id="registrationForm">
        <h2>Registracija</h2>
        <div id="poruka" style="color:red; margin-bottom:10px;"></div>
        <div class="input">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required />
        </div>
        <div class="input">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required />
        </div>
        <div class="buttons">
            <input type="submit" name="submit" value="Register" />
            <a href="login.php"><button type="button">Back to Login</button></a>
        </div>
    </form>
</div>
<script src="script.js"></script>
</body>
</html>

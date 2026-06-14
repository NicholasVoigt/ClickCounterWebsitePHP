<!--==========================================-->
<!--Name: Nicholas Voigt-->
<!--Date: 12/02/25-->
<!--Desc: Click Counter Website PHP-->
<!--==========================================-->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>Login page</title>
</head>
<body>
    <h5>Willard Wonkler Click Emporium</h5>
    <table class = "topTable">
        <tr>
            <th class="current">Login</th>
            <th><a href="register.php">Register</a></th>
        </tr>
    </table>

    <div class ="center">
        <h1>Login Page</h1>
        <form class="" action="" method="post">
      <p> Username:  <input type="text" name="username" value=""> </p>
      <p> Password: <input type="password" name="password" value=""> </p>
      
      <input type="submit" id = "submitButton" name="submitButton" value="Login">
      <br>
      <p> Don't have an account yet? <a href="register.php">What are you waiting for?</a> </p>
    </form>
    </div>

    <div class="center">

    

    <?php
    session_start();

    $servername = "localhost";
    $db_username = "nvoigt";
    $db_password = "password";
    $db_name = "fullStackDb";

    $conn = new mysqli($servername, $db_username, $db_password, $db_name);

    if($conn->connect_error)
    {
        die("connection failed: " . $conn->connect_error);
    }

    if(isset($_POST['submitButton']))
    {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM users WHERE uname='$username' AND pword='$password'";
        $result = $conn->query($sql);

        if($result->num_rows > 0)
        {
            $_SESSION['username'] = $username;
            header("Location: game.php");
            exit();
        }
        else
        {
            echo "<p style='color:red;'>Incorrect username or password.</p>";
        }
    }
    $conn->close();
    ?>

    </div>

    <div class="footer-image">
    <img src="willardwonkler.png" alt="Willard Wonkler Logo">
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>Register Page</title>
</head>
<body>
    <h5>Willard Wonkler Click Emporium</h5>
    <table class = "topTable">
        <tr>
            <th><a href="index.php">Login</th>
            <th class="current">Register</a></th>
        </tr>
    </table>


    <div class ="center">
        <h1>Register Page</h1>
        <form class="" action="" method="post">
      <p> Username:  <input type="text" name="username" value=""> </p>
      <p> Password: <input type="text" name="password" value=""> </p>
      <p> First Name: <input type="text" name="fname" value=""> </p>
      <p> Last Name: <input type="text" name="lname" value=""> </p>
      <input type="submit" id = "registerButton" name="registerButton" value="Register">
    </form>
    </div>

    
    <div class ="center">

    
    <?php

    $servername = "localhost";
    $db_username = "nvoigt";
    $db_password = "password";
    $db_name = "fullStackDb";

    $conn = new mysqli($servername, $db_username, $db_password, $db_name);

    if($conn->connect_error)
    {
        die("connection failed: " . $conn->connect_error);
    }

    
    if (isset($_POST['registerButton']))
    {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];

        $sql = "SELECT * FROM users WHERE uname = '$username'";
        $results = $conn->query($sql);

        if (empty($username) || empty($password) || empty($fname) || empty($lname)) 
        {
            echo "<p style='color:red;'>All fields are required.</p>";
        }
        else
        {
            if ($results->num_rows > 0)
            {
                echo "<p style='color:red;'>Username already taken. Please choose another one.</p>";
            }
            else
            {
                $sql = "INSERT INTO users (uname, pword, fname, lname) VALUES ('$username', '$password', '$fname', '$lname')";
                if ($conn->query($sql) === TRUE)
                {
                    echo "<p style='color:green;'>Account Created! Congratulations, you can now 
                      <a href='index.php'>Click here to login</a>.</p>";
                }
                else
                {
                    echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
                }
            }
        }
    }

    
    ?>
    </div>
</body>
</html>
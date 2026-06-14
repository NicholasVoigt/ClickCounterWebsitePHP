<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>High Score Page</title>
</head>
<body>
    <h5>Willard Wonkler Click Emporium</h5>
    <table class = "topTable">
        <tr>
            <th><a href="game.php">Game</th>
            <th class="current">High Scores</a></th>
            <th><a href="logout.php">Logout</a></th>
        </tr>
    </table>
    
    <?php
    session_start();
    if (!isset($_SESSION['username'])) {
        header("Location: index.php");
        exit();
    }

    $servername = "localhost";
    $db_username = "nvoigt";
    $db_password = "password";
    $db_name = "fullStackDb";

    $conn = new mysqli($servername, $db_username, $db_password, $db_name);

    if ($conn->connect_error) 
    {
        die("Connection failed: " . $conn->connect_error);
    }

    //default = top10
    $mode = $_GET['mode'] ?? 'top10';

    switch ($mode) 
    {
        case 'top10':
            $sql = "
                SELECT users.fname, users.lname, scores.totalclicks, 
                scores.clickspersecond, scores.date
                FROM scores
                INNER JOIN users ON users.uname = scores.uname
                ORDER BY scores.totalclicks DESC
                LIMIT 10
            ";
            $title = "Top 10 High Scores";
            break;

        case 'bottom10':
            $sql = "
                SELECT users.fname, users.lname, scores.totalclicks, 
                scores.clickspersecond, scores.date
                FROM scores
                INNER JOIN users ON users.uname = scores.uname
                ORDER BY scores.totalclicks ASC
                LIMIT 10
            ";
            $title = "Bottom 10 Low Scores";
            break;

        case 'mine':
            $username = $_SESSION['username'];
            $sql = "
                SELECT users.fname, users.lname, scores.totalclicks, 
                scores.clickspersecond, scores.date
                FROM scores
                INNER JOIN users ON users.uname = scores.uname
                WHERE scores.uname = '$username'
                ORDER BY scores.totalclicks DESC
                LIMIT 20
            ";
            $title = "Your Top 20 Scores";
            break;
    }

    $result = $conn->query($sql);
    ?>

    

    <div class="center">
        <h1><?php echo $title; ?></h1>
        <!-- Buttons to switch score types -->
        <button onclick="window.location='highscores.php?mode=top10'">Top 10</button>
        <button onclick="window.location='highscores.php?mode=bottom10'">Bottom 10</button>
        <button onclick="window.location='highscores.php?mode=mine'">My Top 20</button>
    </div>

    
    
    <table class = "leaderboard">
        <tr>
            <th>Name</th>
            <th>Total Clicks</th>
            <th>Clicks/sec</th>
            <th>Date</th>
        </tr>

        <?php
        if ($result->num_rows > 0) 
            {
            while ($row = $result->fetch_assoc()) 
                {
                $fullname = $row['fname'] . " " . $row['lname'];

                echo "<tr>
                        <td>$fullname</td>
                        <td>{$row['totalclicks']}</td>
                        <td>{$row['clickspersecond']}</td>
                        <td>{$row['date']}</td>
                      </tr>";
                }
            } else 
            {
                echo "<tr><td colspan='4'>No scores found.</td></tr>";
            }
        ?>
    </table>




</body>
</html>
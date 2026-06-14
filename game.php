<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

    <title>Game Page</title>
</head>
<body>
    <h5>Willard Wonkler Click Emporium</h5>
    <table class = "topTable">
        <tr>
            <th class="current">Game</th>
            <th><a href="highscores.php">High Scores</a></th>
            <th><a href="logout.php">Logout</a></th>
        </tr>
    </table>



    <div class ="center">
        <h1>Welcome to the clicky page</h1>
    </div>
    

    <?php
    session_start();
    if(!isset($_SESSION['username'])) {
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
    
    //Handle score submission
    if (isset($_POST['submitScore'])) 
    {
        $username = $_SESSION['username'];
        $totalClicks = (int)$_POST['totalClicks'];
        $clicksPerSecond = (float)$_POST['clicksPerSecond'];
        $dateAchieved = date("Y-m-d H:i:s");
        
        $sql = "INSERT INTO scores (uname, totalclicks, clickspersecond, date) VALUES 
        ('$username', '$totalClicks', '$clicksPerSecond', '$dateAchieved')";
        $conn->query($sql);

        $scoreSaved = true;
    }

    $conn->close();
    ?>

    <div class = "center">
        <h2>Time Left: <span id="time">5</span></h2>
        <h2>Clicks: <span id="clicks">0</span></h2>

        <button id="startButton">Start</button>
        <button id="clickButton" disabled>CLICK CLICK CLICK</button>
        <button id="restartButton" disabled>Restart</button>
    </div>

    

    <form id="scoreForm" method="post" style="display:none;">
        <input type="hidden" name="totalClicks" id="totalClicks">
        <input type="hidden" name="clicksPerSecond" id="clicksPerSecond">
        <input type="hidden" name="submitScore" value="1">
    </form>

    <script>
        let clicks = 0;
        let time = 5;
        let timer = null;

        const clickButton = document.getElementById("clickButton");
        const restartButton = document.getElementById("restartButton");
        const startButton = document.getElementById("startButton");
        const timeDisplay = document.getElementById("time");
        const clickDisplay = document.getElementById("clicks");

        function startGame() 
        {
            clicks = 0;
            time = 5;
            clickDisplay.textContent = clicks;
            timeDisplay.textContent = time;

            clickButton.disabled = false;
            restartButton.disabled = true;

            timer = setInterval(() => 
            {
                time--;
                timeDisplay.textContent = time;

                if (time <= 0) 
                {
                    endGame();
                }
            }, 1000);
        }

        function endGame() 
        {
            clearInterval(timer);
            clickButton.disabled = true;
            restartButton.disabled = false;

            let cps = (clicks / 5).toFixed(2);

            document.getElementById("totalClicks").value = clicks;
            document.getElementById("clicksPerSecond").value = cps;

            //send score via fetch so page doesn't reload
            const form = document.getElementById("scoreForm");
            fetch(window.location.href, 
            {
                method: 'POST',
                body: new FormData(form)
            })
        }

        clickButton.onclick = () => 
        {
            clicks++;
            clickDisplay.textContent = clicks;
        };

        restartButton.onclick = () => 
        {
            startGame();
        };

        startButton.onclick = () => 
        {
            startButton.style.display = "none";
            startGame();
        };
    </script>
    
</body>
</html>
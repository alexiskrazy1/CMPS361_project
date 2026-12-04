<?php
require_once "auth.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Video Game Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>VIDEO GAME HUB</h1>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>

    <p>Welcome to your gaming destination.</p>

    <div class="menu">
        <a href="games.php">View Video Games</a>

        <a href="add_game.php">Add a New Game</a>

        <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>

<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Video Game Hub</title>
</head>
<body>

<h1>Welcome to Video Game Hub!</h1>

<h2>Hello, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>

<p>You have successfully logged into your video game account.</p>

<h3>Explore Video Games</h3>

<ul>
    <li>Action Games</li>
    <li>Adventure Games</li>
    <li>Sports Games</li>
    <li>Racing Games</li>
    <li>Role-Playing Games</li>
</ul>

<a href="logout.php">Log Out</a>

</body>
</html>

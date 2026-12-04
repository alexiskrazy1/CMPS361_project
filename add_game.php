
<?php
require_once "auth.php";
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"] ?? "");
    $genre = trim($_POST["genre"] ?? "");
    $platform = trim($_POST["platform"] ?? "");
    $priceInput = trim($_POST["price"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($title == "" || $genre == "" || $platform == "" || $priceInput == "") {

        $message = "Please complete all required fields.";

    } elseif (!is_numeric($priceInput) || (float)$priceInput < 0) {

        $message = "Please enter a valid non-negative price.";

    } else {

        $price = (float)$priceInput;

        try {

            $sql = "INSERT INTO games
                    (title, genre, platform, price, description)
                    VALUES
                    (:title, :genre, :platform, :price, :description)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":title" => $title,
                ":genre" => $genre,
                ":platform" => $platform,
                ":price" => $price,
                ":description" => $description
            ]);

            header("Location: games.php");
            exit;

        } catch (PDOException $e) {

            $message = "Unable to add game. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add a Video Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>ADD A VIDEO GAME</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Game Title:</label>
        <input type="text" name="title" required>

        <label>Genre:</label>
        <input type="text" name="genre" required>

        <label>Platform:</label>
        <input type="text" name="platform" required>

        <label>Price:</label>
        <input type="number" name="price"
               min="0" step="0.01" required>

        <label>Description:</label>
        <textarea name="description"></textarea>

        <button type="submit">Add Game</button>

    </form>

    <p><a href="games.php">Back to Game Catalog</a></p>
    <p><a href="dashboard.php">Back to Home</a></p>

</div>

</body>
</html>

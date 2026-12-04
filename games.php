
<?php
require_once "auth.php";
require_once "config.php";

// Pagination settings
$gamesPerPage = 5;
$page = isset($_GET["page"]) ? max(1, (int)$_GET["page"]) : 1;

// Count total games
$totalGames = (int)$pdo->query("SELECT COUNT(*) FROM games")->fetchColumn();

$totalPages = max(1, (int)ceil($totalGames / $gamesPerPage));
$page = min($page, $totalPages);

$offset = ($page - 1) * $gamesPerPage;

// Retrieve games for current page
$sql = "SELECT * FROM games ORDER BY id DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);

$stmt->bindValue(":limit", $gamesPerPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);

$stmt->execute();

$games = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Video Game Catalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>VIDEO GAME CATALOG</h1>

    <p>Browse our collection of video games.</p>

    <a href="dashboard.php">Home</a>
    <a href="add_game.php">Add Game</a>
    <a href="logout.php">Logout</a>

    <div class="game-list">

        <?php if (count($games) > 0): ?>

            <?php foreach ($games as $game): ?>

                <div class="game-card">

                    <h2>
                        <?php echo htmlspecialchars($game["title"]); ?>
                    </h2>

                    <p>
                        <strong>Genre:</strong>
                        <?php echo htmlspecialchars($game["genre"]); ?>
                    </p>

                    <p>
                        <strong>Platform:</strong>
                        <?php echo htmlspecialchars($game["platform"]); ?>
                    </p>

                    <p>
                        <strong>Price:</strong>
                        $<?php echo number_format((float)$game["price"], 2); ?>
                    </p>

                    <p>
                        <?php echo htmlspecialchars($game["description"] ?? ""); ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No games have been added yet.</p>

        <?php endif; ?>

    </div>

    <!-- Pagination -->
    <div class="pagination">

        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>">Previous</a>
        <?php endif; ?>

        <span>Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>

        <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>">Next</a>
        <?php endif; ?>

    </div>

</div>

</body>
</html>

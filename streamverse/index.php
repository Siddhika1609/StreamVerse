<?php
// Database connection
$host = '127.0.0.1';
$db   = 'streamverse';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Fetch movies
$query = $pdo->query("SELECT id, title, description, image, genre, year, rating FROM movies");
$movies = $query->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>StreamVerse</title>
    <style>
        body { font-family: Arial, sans-serif; background: #111; color: #fff; }
        .movie { margin-bottom: 20px; padding: 10px; border: 1px solid #444; }
        .movie img { max-width: 200px; display: block; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h1>Welcome to StreamVerse</h1>

    <?php foreach($movies as $movie): ?>
        <div class="movie">
            <h2><?php echo htmlspecialchars($movie['title']); ?> (<?php echo $movie['year']; ?>)</h2>
            <p><strong>Genre:</strong> <?php echo htmlspecialchars($movie['genre']); ?></p>
            <p><strong>Rating:</strong> <?php echo $movie['rating']; ?></p>
            <p><?php echo htmlspecialchars($movie['description']); ?></p>
            <?php if($movie['image']): ?>
                <img src="images/<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

</body>
</html>

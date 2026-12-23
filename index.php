<?php
require_once 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $snackName = $_POST['snackName'] ?? '';
    $price = $_POST['price'] ?? '';

    if (!empty($snackName) && !empty($price)) {
        $stmt = $pdo->prepare("INSERT INTO exam_snacks (snackName, price) VALUES (:snackName, :price)");
        $stmt->execute(['snackName' => $snackName, 'price' => $price]);
        header("Location: index.php");
        exit();
    }
}

$stmt = $pdo->query("SELECT * FROM exam_snacks");
$snacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exam Snacks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Exam Snacks Management</h1>
    <form method="POST" action="">
        <div><label for="snackName">Snack Name:</label><input type="text" id="snackName" name="snackName" required></div>
        <div><label for="price">Price:</label><input type="number" id="price" name="price" step="0.01" required></div>
        <button type="submit">Add Snack</button>
    </form>
    <hr>
    <h2>Snack List</h2>
    <div class="card-container">
        <?php foreach ($snacks as $snack): ?>
            <div class="card">
                <?php foreach ($snack as $key => $value): ?>
                    <p><strong><?php echo htmlspecialchars($key); ?>:</strong> <?php echo htmlspecialchars($value); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
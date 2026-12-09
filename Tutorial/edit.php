<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: products.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM Products WHERE ProductID = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    exit('Product not found.');
}

$name = $product['ProductName'];
$price = $product['Price'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter a name of up to 100 characters.';
    } elseif (!is_numeric($price) || $price < 0) {
        $error = 'Enter a price of 0 or more.';
    } else {
        $stmt = $pdo->prepare(
            'UPDATE Products SET ProductName = ?, Price = ?
             WHERE ProductID = ?'
        );
        $stmt->execute([$name, $price, $id]);
        header('Location: products.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit product</title>
</head>
<body>
    <h1>Edit product</h1>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <p>Name: <input type="text" name="name"
            value="<?= htmlspecialchars($name) ?>"></p>
        <p>Price: <input type="text" name="price"
            value="<?= htmlspecialchars($price) ?>"></p>
        <button type="submit">Save</button>
    </form>
    <p><a href="products.php">Back to products</a></p>
</body>
</html>

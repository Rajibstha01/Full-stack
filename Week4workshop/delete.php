<?php
// require 'auth_check.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Image FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Course not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        if (!empty($course['Image'])) {
            $path = __DIR__ . '/uploads/' . basename($course['Image']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <header>
        <nav>
            <a class="nav-title">Gurukul</a>
            <ul class="nav-link">
                <li><a href="index.php">Home</a></li>
                <li><a href="add.php">Add Course</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Delete Course</h1>
        <br>
        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <br>
        <p>Are you sure you want to delete
            <br>
            <strong><?= htmlspecialchars($course['Title']) ?></strong></p>
        <form method="post">
            <strong><button type="submit">Yes, delete</button>  </strong>
            <a href="index.php">Cancel</a>
        </form>
    </main>
</body>
</html>

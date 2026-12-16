<?php 
	// require 'auth_check.php';
	require __DIR__ . '/connect.php';

    $errors = [];
	$title = '';
	$description = '';
	$alt = '';
	$LengthWeeks = '';
	$LevelID = false;
	
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = trim($_POST['title'] ?? '');
	$description = trim($_POST['description'] ?? '');
	$alt = trim($_POST['alt'] ?? '');
	$LengthWeeks = trim($_POST['length_weeks'] ?? '');
    $LevelID = filter_var($_POST['LevelID'] ?? '', FILTER_VALIDATE_INT);

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Enter a title of up to 100 characters.';
    }
    if ($description === '') {
        $errors[] = 'Enter a description.';
    }
    if (!is_numeric($LengthWeeks) || (int)$LengthWeeks < 1) {
        $errors[] = 'Enter a length in weeks (1 or more).';
    }
    if ($LevelID === false || $LevelID < 1) {
        $errors[] = 'Please choose a valid level.';
    }

    $uploadDir    = __DIR__ . '/uploads/';
	$maxSize      = 2 * 1024 * 1024; // 2 MB
	$allowed = [
	    'image/jpeg' => 'jpg',
	    'image/png'  => 'png',
	    'image/webp' => 'webp',
	];

	$thumbnailFile = null;
    $uploadedPath  = null;
    $mime          = null;
    $file          = $_FILES['file'] ?? null;

     if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); 
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    } else {
        $errors[] = 'Please choose an image.';
    }

    if (!$errors && $mime !== null) {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath  = $uploadDir . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath  = null;
        }
    }
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (Title, Description, Image, Alt, LengthWeeks, LevelID)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([$title, $description, $thumbnailFile, $alt, $LengthWeeks, $LevelID]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); 
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
	        }
	    }
	}
$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelName')->fetchAll();
 ?> 
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
	<header>    
        <nav>
            <a class="nav-title">Gurukul</a>
            <ul class="nav-link">    
                <li><a href="index.php">Home</a></li>
                <li><a href="#Course">Course</a></li>
                <li><a href="#assignment">Assignment</a></li>
            </ul>
        </nav>
    </header>
    <main>
	    <h1>Add Course</h1>
	    <br>
	    <?php foreach ($errors as $e): ?>
	    	<p><?= htmlspecialchars($e) ?></p>
		<?php endforeach; ?>
	    <form method="post" enctype="multipart/form-data">
            <p><b>Title:</b><br> <input type="text" name="title" value="<?= htmlspecialchars($title) ?>"></p>
            <p><b>Description: </b><br><input type="text" name="description" value="<?= htmlspecialchars($description) ?>"></p>
            <p>
                <label for="file"><b>Image (JPG, PNG or WEBP, maximum 2 MB)</b></label><br>
                <input type="file" id="file" name="file"
                       accept="image/jpeg,image/png,image/webp">
            </p>
            <p><b>Alt text:</b><br> <input type="text" name="alt" value="<?= htmlspecialchars($alt) ?>"></p>
            <p><b>Length (weeks): </b><br><input type="text" name="length_weeks" value="<?= htmlspecialchars($LengthWeeks) ?>"></p>
            <p><b>Level:</b>
                <select name="LevelID">
                    <option value="">-- Choose a level --</option>
                    <?php foreach ($levels as $lev): ?>
                        <option value="<?= (int) $lev['LevelID'] ?>"
                            <?= (int) $lev['LevelID'] === $LevelID ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lev['LevelName']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <button type="submit">Add</button>
        </form>
    </main>
</body>
</html>
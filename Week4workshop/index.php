
<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/function.php';

$search = trim($_GET['q'] ?? '');
$levelId = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(c.Title LIKE :title OR c.Description LIKE :description)';
    $params['title'] = '%' . $search . '%';
    $params['description'] = '%' . $search . '%';
}

if ($levelId !== false && $levelId > 0) {
    $where[] = 'c.LevelID = :level';
    $params['level'] = $levelId;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course c INNER JOIN Level l ON c.LevelID = l.LevelID';

$allStmt = $pdo->prepare(
    'SELECT c.CourseID, c.Title, c.Description, c.Image, c.Alt, c.LengthWeeks, l.LevelName
     FROM Course c
     INNER JOIN Level l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID DESC'
);
$allStmt->execute();
$allCourses = $allStmt->fetchAll();

$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
$intermediateCourses = getCoursesByLevel($allCourses, "Intermediate");
$advanceCourses = getCoursesByLevel($allCourses, "Advanced");
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);

$levels = $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelName')->fetchAll();
$countStmt = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$countStmt->execute($params);
$totalRecords = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT c.CourseID, c.Title, c.Description, c.Image, c.Alt, c.LengthWeeks, l.LevelName'
     . $fromSql . $whereSql
     . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$FeaturedCourses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Gurukul</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <a class="nav-title">Gurukul</a>
            <ul class="nav-link">
                <li><a href="index.php">Home</a></li>
                <li><a href="courses.php">Course</a></li>
                <li><a href="#assignment">Assignment</a></li>
                <li><a href="add.php">Add Course</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="content">
            <div id="home" class="hero">
                <img src="uploads/logo.png" alt="logo">
                <div class="hero-text">
                    <h1>Gurukul</h1>
                    <p>This is the place of the collection of all of the learning material of the college and university.</p>
                    <a href="#Course" class="button">Browse course</a>
                </div>
            </div>
            <section class="gallery-section" id="Course">
                <h2>Courses</h2>
                <form method="get" action="index.php" class="search-form">
                    <input type="search" name="q" placeholder="Search courses" value="<?= htmlspecialchars($search) ?>">
                    <select name="level">
                        <option value="">All levels</option>
                        <?php foreach ($levels as $level): ?>
                            <option value="<?= (int) $level['LevelID'] ?>" <?= ($levelId !== false && (int) $level['LevelID'] === $levelId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level['LevelName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Search</button>
                    <a href="index.php">Reset</a>
                </form>
                <p>Showing <?= count($FeaturedCourses) ?> of <?= $totalRecords ?> courses.</p>
                <div class="gallery">
                    <?php foreach ($FeaturedCourses as $course): ?>
                        <article class="card">
                            <?php if (!empty($course['Image'])): ?>
                                <img src="uploads/<?= htmlspecialchars($course['Image']) ?>" alt="<?= htmlspecialchars($course['Alt']) ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h3><?= htmlspecialchars($course['Title']) ?></h3>
                                <p><?= htmlspecialchars($course['Description']) ?></p>
                                <p>Level: <?= htmlspecialchars($course['LevelName']) ?></p>
                                <a href="#" class="card-link">Read more</a>
                                <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                                <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                    <?php if (empty($FeaturedCourses)): ?>
                        <p>No courses found.</p>
                    <?php endif; ?>
                </div>
            </section>
            <div class="pagination">
                <?php
                for ($i = 1; $i <= $totalPages; $i++) {
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($levelId !== false && $levelId > 0) {
                        $linkParams['level'] = $levelId;
                    }
                    $url = 'index.php?' . http_build_query($linkParams);
                    if ($i === $page) {
                        echo '<strong class="current-page">' . $i . '</strong> ';
                    } else {
                        echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                    }
                }
                ?>
            </div>
                <section class="gallery-section" id="glance">
                <h2>Course at a Glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>Total study time: <?= htmlspecialchars((string) formatDuration($totalWeeks)) ?></p>
            </section>
            <div id="assignment">
                <h2>Assignment</h2>
                <video width="75%" height="360" controls>
                    <source src="Video/study.mp4" type="video/mp4">
                </video>
                <audio controls>
                    <source src="Video/education.mp3" type="audio/mpeg">
                </audio>
            </div>
            <aside id="todo-list">
                <h3>Todo checklist</h3>
                <ul>
                    <li>
                        <input type="checkbox">
                        <label>Do the assignment of math</label>
                    </li>
                    <li>
                        <input type="checkbox">
                        <label>Submit Fullstack assignment</label>
                    </li>
                    <li>
                        <input type="checkbox">
                        <label>Read for AI/ML exam</label>
                    </li>
                </ul>
            </aside>
        </div>
    </main>
    <footer>
        <p>Gurukul</p>
        <p>A place to access all of the files of the course you are reading at your university</p>
        <small>Built for 5CS045 Full Stack Web Development, Week 1.</small>
    </footer>
</body>
</html>

<?php 
    require_once 'connect.php';
    require_once 'function.php';

    $stmt = $pdo->prepare(
        'SELECT c.CourseID, c.Title, c.Description, c.Image, c.Alt, c.LengthWeeks, l.LevelName
         FROM Course c
         INNER JOIN Level l ON c.LevelID = l.LevelID
         ORDER BY c.CourseID DESC'
    );
    $stmt->execute();
    $FeaturedCourses = $stmt->fetchAll();

    $beginnerCourses = getCoursesByLevel($FeaturedCourses, "Beginner");
    $intermediateCourses = getCoursesByLevel($FeaturedCourses, "Intermediate");
    $advanceCourses = getCoursesByLevel($FeaturedCourses, "Advanced");
    $courseSummaries = getCourseSummaries($FeaturedCourses);
    $totalWeeks = getTotalWeeks($FeaturedCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Gurukul</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Rozha+One&family=Lora:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <header>    
        <nav>
            <a class="nav-title">Gurukul</a>
            <ul class="nav-link">    
                <li><a href="index.php">Home</a></li>
                <li><a href="#Course">Course</a></li>
                <li><a href="#assignment">Assignment</a></li>
                <li><a href="add.php">Add Course</a>
            </ul>
        </nav>
    </header>
    <main>  
    <section class="gallery-section" id="beginner-courses">
        <h2>Beginner Courses</h2>
        <div class="gallery">
            <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
                <img src="uploads/<?= htmlspecialchars($course["Image"] ?? '') ?>" alt="<?= htmlspecialchars($course["Alt"] ?? '') ?>">
                <div class="card-body">
                    <h3><?= $course["Title"] ?></h3>
                    <p><?= $course["Description"] ?></p>
                    <a href="#" class="card-link">Read more</a>
                    <a href="edit.php?id=<?= $course["CourseID"] ?>">Edit</a>
                    <a href="delete.php?id=<?= $course['CourseID'] ?>">Delete</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <br>
    <section class="gallery-section" id="Intermediate-courses">
        <h2>Intermediate Courses</h2>
        <div class="gallery">
            <?php foreach ($intermediateCourses as $course): ?>
            <article class="card">
                <img src="uploads/<?= htmlspecialchars($course["Image"] ?? '') ?>" alt="<?= htmlspecialchars($course["Alt"] ?? '') ?>">
                <div class="card-body">
                    <h3><?= $course["Title"] ?></h3>
                    <p><?= $course["Description"] ?></p>
                    <a href="#" class="card-link">Read more</a>
                    <a href="edit.php?id=<?= $course["CourseID"] ?>">Edit</a>
                    <a href="delete.php?id=<?= $course['CourseID'] ?>">Delete</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <br>
    <section class="gallery-section" id="Advanced-courses">
        <h2>Advance Courses</h2>
        <div class="gallery">
            <?php foreach ($advanceCourses as $course): ?>
            <article class="card">
                <img src="uploads/<?= htmlspecialchars($course["Image"] ?? '') ?>" alt="<?= htmlspecialchars($course["Alt"] ?? '') ?>">
                <div class="card-body">
                    <h3><?= $course["Title"] ?></h3>
                    <p><?= $course["Description"] ?></p>
                    <a href="#" class="card-link">Read more</a>
                    <a href="edit.php?id=<?= $course["CourseID"] ?>">Edit</a>
                    <a href="delete.php?id=<?= $course['CourseID'] ?>">Delete</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <br>
    <footer>
        <p>Gurukul</p>
        <p>A place to access all of the files of the course you are reading at you university</p>
        <small>Built for 5CS045 Full Stack Web Development, Week 1.</small>
    </footer>
</body>
</html>
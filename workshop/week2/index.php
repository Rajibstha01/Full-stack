<?php 
    require_once 'function.php';

    $FeaturedCourses = [ 
        
        [ "title" => "Computer Networking",
          "description" => "In this module you will learn how network works and how the network travels", 
          "image" => "Images/computernetworking.jpg", 
          "alt" => "Computer Networking", 
          "category" => ["Level" => "Beginner", "Length" => 6]], 

        [ "title" => "Cyber Security", 
          "description" => "learn how to protect and defend security threats.", 
          "image" => "Images/cybersecurity.jpg", 
          "alt" => "Cyber Security image", 
          "category" => ["Level" => "Intermediate", "Length" => 8]], 
        
        [ "title" => "Math", 
          "description" => "Finding all of the thing that universe is made of off.", 
          "image" => "Images/math.jpg", 
          "alt" => "Math image", 
          "category" => ["Level" => "Beginner", "Length" => 5]], 
        
        [ "title" => "Full Stack", 
          "description" => "Every thing begin here from frontend to backend.", 
          "image" => "Images/fullstack.jpg", 
          "alt" => "Frontend and Backend image", 
          "category" => ["Level" => "Advanced", "Length" => 10]],
        
        [ "title" => "Database", 
          "description" => "Place to store all of the data.", 
          "image" => "Images/databases.avif", 
          "alt" => "Database image", 
          "category" => ["Level" => "Beginner", "Length" => 4]],
      ];
    // $beginnerCourses = array_filter( 
    //     $FeaturedCourses, 
    //     fn($course) => $course["category"]["Level"] === "Beginner" 
    // );
    // $intermediateCourses = array_filter( 
    //     $FeaturedCourses, 
    //     fn($course) => $course["category"]["Level"] === "Intermediate" 
    // );
    // $advanceCourses = array_filter( 
    //     $FeaturedCourses, 
    //     fn($course) => $course["category"]["Level"] === "Advanced" 
    // );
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
                <li><a href="#home">Home</a></li>
                <li><a href="#Course">Course</a></li>
                <li><a href="#assignment">Assignment</a></li>
            </ul>
        </nav>
    </header>
    <main>  
    <div class="content">
            
        <div id="home" class="hero"> 
            <img src="Images/logo.png" alt="logo">
            <div class="hero-text">
                <h1>Gurukul</h1>
                <p> This is the place of the collection of all of the learning material of the college and university.
                </p>  
                <a href="#Course" class="button">Browse course</a>
            </div>
        </div>
    <section class="gallery-section" id="Course">
        <h2>Courses</h2>
        <div class="gallery">
            <?php foreach ($FeaturedCourses as $course): ?>
            <article class="card">
                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                <div class="card-body">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <a href="#" class="card-link">Read more</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="gallery-section" id="beginner-courses">
        <h2>Beginner Courses</h2>
        <div class="gallery">
            <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                <div class="card-body">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <a href="#" class="card-link">Read more</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
   <section class="gallery-section" id="Intermediate-courses">
        <h2>Intermediate Courses</h2>
        <div class="gallery">
            <?php foreach ($intermediateCourses as $course): ?>
            <article class="card">
                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                <div class="card-body">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <a href="#" class="card-link">Read more</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="gallery-section" id="Advanced-courses">
        <h2>Advance Courses</h2>
        <div class="gallery">
            <?php foreach ($advanceCourses as $course): ?>
            <article class="card">
                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                <div class="card-body">
                    <h3><?= $course["title"] ?></h3>
                    <p><?= $course["description"] ?></p>
                    <a href="#" class="card-link">Read more</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="gallery-section" id="glance">
        <h2>Course at a Glance</h2>
        <ul>
            <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
            <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
    </section>
    <div id="assignment">
        <h2>
            Assignment
        </h2>
        <video width="75%" height="360" controls>
            <source src="Video/yapping.mp4" type="video/mp4">
        </video>

        <audio controls>
            <source src="Video/RickRoll.mp3" type="audio/mpeg">
        </audio>

    </div>
    </div>
        <aside id="todo-list">
            <h3> Todo checklist </h3>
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
    </main>
    <footer>
        <p>Gurukul</p>
        <p>A place to access all of the files of the course you are reading at you university</p>
        <small>Built for 5CS045 Full Stack Web Development, Week 1.</small>
    </footer>
</body>
</html>
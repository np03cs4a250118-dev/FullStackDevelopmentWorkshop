
<?php
require_once 'functions.php';

$courses = [
    [
        "title" => "Web Development Basic",
        "description" => "Build pages with HTML, CSS and a little JavaScript",
        "image" => "https://picsum.photos/seed/webdev/400/240",
        "alt" => "Laptop showing HTML code in an editor",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],
    [
        "title" => "Databases with SQL",
        "description" => "Design tables, write queries and understand relationships",
        "image" => "https://picsum.photos/seed/database/400/240",
        "alt" => "Server racks representing databases",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 10
        ]
    ],
    [
        "title" => "Math for computing",
        "description" => "Logic, sets and algebra explained with real examples",
        "image" => "https://picsum.photos/seed/maths/400/240",
        "alt" => "Notebook filled with mathematical equations",
        "category" => [
            "Level" => "Professional",
            "Length" => 24
        ]
    ]
];

$filt = getCoursesByLevel($courses, "Beginner");
$nwtitl = getCourseSummaries($courses);
$redu = getTotalWeeks($courses);

require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeNest - Learn, Build & Grow</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <div class="logo">
        <span class="logo-icon">&lt;/&gt;</span>
        <h1>CodeNest</h1>
    </div>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner</a>
        <a href="#about">About</a>
    </nav>
</header>

<main>

    <section class="hero" id="home">
        <div class="hero-content">
            <p class="tag">YOUR LEARNING SPACE</p>
            <h2>Learn Something.<br><span>Build Something.</span></h2>
            <p>
                Explore programming, databases and computing concepts.
                Start learning new skills and turn your ideas into reality.
            </p>
            <a href="#courses" class="hero-button">Explore Courses →</a>
        </div>

        <div class="hero-decoration">
            <div class="code-box">
                <p>01 &nbsp; function learn() {</p>
                <p>02 &nbsp;&nbsp; return "Success";</p>
                <p>03 &nbsp; }</p>
                <br>
                <p class="code-green">// Keep Learning!</p>
            </div>
        </div>
    </section>

    <section class="courses-section" id="courses">
        <div class="section-heading">
            <p class="tag">START LEARNING</p>
            <h2>Explore Our Courses</h2>
            <p>Choose a subject and begin your learning journey.</p>
        </div>

        <div class="card-row">

            <?php foreach ($courses as $cor): ?>
                <article class="card">
                    <img src="<?= $cor["image"] ?>" alt="<?= $cor["alt"] ?>">
                    <h3><?= $cor["title"] ?></h3>
                    <p><?= $cor["description"] ?></p>
                    <span><?= $cor["category"]["Level"] ?></span>
                    <span><?= formatDuration($cor["category"]["Length"]) ?></span>
                </article>
            <?php endforeach; ?>

        </div>
    </section>

    <section class="courses-section" id="beginner">
        <div class="section-heading">
            <p class="tag">START WITH THE BASICS</p>
            <h2>Beginner Courses</h2>
            <p>Courses suitable for beginners.</p>
        </div>

        <div class="card-row">

            <?php foreach ($filt as $cor): ?>
                <article class="card">
                    <img src="<?= $cor["image"] ?>" alt="<?= $cor["alt"] ?>">
                    <h3><?= $cor["title"] ?></h3>
                    <p><?= $cor["description"] ?></p>
                    <span><?= $cor["category"]["Level"] ?></span>
                    <span><?= formatDuration($cor["category"]["Length"]) ?></span>
                </article>
            <?php endforeach; ?>

        </div>
    </section>

    <section class="courses-section">
        <div class="section-heading">
            <p class="tag">QUICK OVERVIEW</p>
            <h2>Course at a glance</h2>
        </div>

        <ul>
            <?php foreach ($nwtitl as $last): ?>
                <li><?= $last ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="courses-section">
        <div class="section-heading">
            <p class="tag">YOUR LEARNING JOURNEY</p>
            <h2>Total Study Time</h2>
            <p>Total study time: <?= $redu ?> weeks</p>
        </div>
    </section>

    <section class="about-section" id="about">
        <div>
            <p class="tag">ABOUT CODENEST</p>
            <h2>A better way to learn technology.</h2>
        </div>

        <p>
            CodeNest is a learning space designed for students who want
            to improve their technical knowledge, develop practical skills
            and explore the world of computing.
        </p>
    </section>

</main>

<footer>
    <h2>CodeNest <span>&lt;/&gt;</span></h2>
    <p>Learn, Build & Grow.</p>
    <p class="copyright">© 2026 CodeNest. All rights reserved.</p>
</footer>

</body>
</html>

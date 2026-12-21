
<?php
require_once 'functions.php';
require_once 'connect.php';

try {
    $search = trim($_GET['q'] ?? '');
    $filter = trim($_GET['filter'] ?? '');
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $perPage = 10;

    $sql = " FROM Courses WHERE CourseName LIKE ?";
    $params = ['%' . $search . '%'];

    if ($filter !== '') {
        $sql .= " AND Level = ?";
        $params[] = $filter;
    }

    $countSql = "SELECT COUNT(*)" . $sql;
    $countStmt = $conn->prepare($countSql);
    $countStmt->execute($params);

    $totalRecords = (int) $countStmt->fetchColumn();
    $totalPages = max(1, (int) ceil($totalRecords / $perPage));

    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $courseSql = "SELECT CourseID, CourseName, Description, Level, DurationWeeks"
                 . $sql . " LIMIT $perPage OFFSET $offset";

    $stmt = $conn->prepare($courseSql);
    $stmt->execute($params);

    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    $courses = [];
    $totalPages = 1;
    $page = 1;
}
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
        <a href="add.php">add courses</a>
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

        <form method="get" action="index.php">
            <input
                type="search"
                name="q"
                placeholder="Search courses..."
                value="<?= htmlspecialchars($search) ?>"
            >

            <select name="filter">
                <option value="">All Levels</option>
                <option value="Beginner" <?= $filter === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                <option value="Intermediate" <?= $filter === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                <option value="Advanced" <?= $filter === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <div class="card-row">

            <?php if (empty($courses)): ?>
                <p>No courses found.</p>
            <?php else: ?>

                <?php foreach ($courses as $cor): ?>
                    <article class="card">
                        <h3><?= htmlspecialchars($cor["CourseName"]) ?></h3>
                        <p><?= htmlspecialchars($cor["Description"]) ?></p>
                        <span><?= htmlspecialchars($cor["Level"]) ?></span>
                        <span><?= formatDuration($cor["DurationWeeks"]) ?></span>
                        <a href="update.php?id=<?= $cor['CourseID'] ?>">Edit Course</a>
                        <a href="delete.php?id=<?= $cor['CourseID'] ?>"
                        onclick="return confirm('Are you sure you want to delete this course?');">
                        Delete Course
                        </a>
                    </article>
                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?<?= http_build_query(['q' => $search, 'filter' => $filter, 'page' => $page - 1]) ?>">Previous</a>
            <?php endif; ?>

            <span>Page <?= $page ?> of <?= $totalPages ?></span>

            <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query(['q' => $search, 'filter' => $filter, 'page' => $page + 1]) ?>">Next</a>
            <?php endif; ?>
        </div>

    </section>

    <section class="courses-section" id="beginner">
        <div class="section-heading">
            <p class="tag">START WITH THE BASICS</p>
            <h2>Beginner Courses</h2>
            <p>Courses suitable for beginners.</p>
        </div>

        <div class="card-row">

            <?php
            $beginnerCourses = array_filter($courses, function ($course) {
                return $course["Level"] === "Beginner";
            });
            ?>

            <?php if (empty($beginnerCourses)): ?>
                <p>No beginner courses found.</p>
            <?php else: ?>

                <?php foreach ($beginnerCourses as $cor): ?>
                    <article class="card">
                        <h3><?= htmlspecialchars($cor["CourseName"]) ?></h3>
                        <p><?= htmlspecialchars($cor["Description"]) ?></p>
                        <span><?= htmlspecialchars($cor["Level"]) ?></span>
                        <span><?= formatDuration($cor["DurationWeeks"]) ?></span>
                    </article>
                <?php endforeach; ?>

            <?php endif; ?>

        </div>
    </section>

    <section class="courses-section">
        <div class="section-heading">
            <p class="tag">QUICK OVERVIEW</p>
            <h2>Course at a glance</h2>
        </div>

        <ul>
            <?php foreach ($courses as $cor): ?>
                <li>
                    <?= htmlspecialchars($cor["CourseName"]) ?>
                    - <?= htmlspecialchars($cor["Level"]) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="courses-section">
        <div class="section-heading">
            <p class="tag">YOUR LEARNING JOURNEY</p>
            <h2>Total Study Time</h2>

            <?php
            $totalWeeks = 0;

            foreach ($courses as $cor) {
                $totalWeeks += $cor["DurationWeeks"];
            }
            ?>

            <p>Total study time: <?= $totalWeeks ?> weeks</p>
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

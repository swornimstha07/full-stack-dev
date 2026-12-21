<?php
require_once 'functions.php';
require 'connect.php';

// 1. Read what the user typed
$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// 2. Build the WHERE part (search is always on, filter only if chosen)
$where  = 'WHERE c.Title LIKE :search';
$params = ['search' => '%' . $search . '%'];

if ($filter !== '') {
    $where .= ' AND c.LevelID = :filter';
    $params['filter'] = $filter;
}

// 3. Count the matching courses, then work out the pages
$stmt = $pdo->prepare('SELECT COUNT(*) FROM Course c ' . $where);
$stmt->execute($params);
$totalRecords = (int) $stmt->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

// 4. Get only the courses for this page
$stmt = $pdo->prepare(
    "SELECT c.CourseID, c.Title, c.Description, c.Image, c.Weeks, l.LevelDifficulty
     FROM Course c
     JOIN CourseLevel l ON c.LevelID = l.LevelID
     $where
     ORDER BY c.CourseID DESC
     LIMIT $perPage OFFSET $offset"
);
$stmt->execute($params);

// levels for the dropdown
$levels = $pdo->query('SELECT * FROM CourseLevel')->fetchAll();

// 5. Put the rows in the shape functions.php expects
$featuredCourses = [];
foreach ($stmt->fetchAll() as $row) {
    $img = $row["Image"] ?? '';
    // old rows hold a web link, new rows hold an uploaded file name
    if ($img !== '' && !str_starts_with($img, 'http')) {
        $img = 'uploads/' . rawurlencode($img);
    }
    $featuredCourses[] = [
        "id" => $row["CourseID"],
        "title" => $row["Title"],
        "description" => $row["Description"] ?? '',
        "image" => $img,
        "alt" => $row["Title"],
        "category" => ["Level" => $row["LevelDifficulty"], "Length" => $row["Weeks"]]
    ];
}

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>learnWithUs</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <header>
        <h1>Learn With Us</h1>
        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="add.php">Add Course</a>
            <a href="#media">Media</a>
            <a href="#news">Announcement</a>
        </nav>
    </header>

    <div class="layout">
        <main>
            <section id="courses">
                <h2>Courses</h2>

                <form method="get" action="index.php" class="search-form">
                    <input type="search" name="q" placeholder="Search"
                        value="<?= htmlspecialchars($search) ?>">

                    <select name="filter">
                        <option value="">All levels</option>
                        <?php foreach ($levels as $l): ?>
                            <option value="<?= $l['LevelID'] ?>" <?= (string) $l['LevelID'] === $filter ? 'selected' : '' ?>>
                                <?= htmlspecialchars($l['LevelDifficulty']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Search</button>
                    <a href="index.php">Reset</a>
                </form>

                <div class="cards">
                    <?php if (!$featuredCourses): ?>
                    <p>No records found.</p>
                    <?php endif; ?>

                    <?php foreach ($featuredCourses as $course): ?>
                    <article>
                        <?php if ($course["image"] !== ''): ?>
                        <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                        <span><?= htmlspecialchars($course["category"]["Level"]) ?> - <?= formatDuration($course["category"]["Length"]) ?></span>
                        <a href="edit.php?id=<?= (int) $course["id"] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $course["id"] ?>">Delete</a>
                    </article>
                    <?php endforeach; ?>
                </div>

                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php
                        $url = 'index.php?' . http_build_query([
                            'q' => $search,
                            'filter' => $filter,
                            'page' => $i
                        ]);
                        ?>
                        <a href="<?= htmlspecialchars($url) ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="cards">
                    <?php foreach ($beginnerCourses as $course): ?>
                    <article>
                        <?php if ($course["image"] !== ''): ?>
                        <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                        <p><?= htmlspecialchars($course["description"]) ?></p>
                        <span><?= htmlspecialchars($course["category"]["Level"]) ?> - <?= formatDuration($course["category"]["Length"]) ?></span>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="glance">
                <h2>Course at a glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
            </section>

            <section id="media">
                <h2>Media</h2>
                <figure>
                    <img src="" alt="image">
                </figure>
                <video controls>
                    <source src="">
                </video>
                <audio controls>
                    <source src="">
                </audio>
            </section>

            <section id="news">
                <h2>Announcements</h2>
                <ul>
                    <li>New Fullstack development notes added</li>
                    <li>Tutorial class on Friday</li>
                </ul>
            </section>
        </main>

        <aside>
            <h2>Quick Links</h2>
            <ul>
                <li><a href="#">Past Papers</a></li>
                <li><a href="#">Timetable</a></li>
                <li><a href="#">Library</a></li>
            </ul>
        </aside>
    </div>

    <footer>
        <div>
            <h3>Learn With Us</h3>
            <p>Simple learning for every student.</p>
        </div>
        <div>
            <h3>Contact</h3>
            <p>learnwithus@gmail.com</p>
        </div>
    </footer>
</body>
</html>
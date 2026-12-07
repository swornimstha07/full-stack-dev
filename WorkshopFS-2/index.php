<?php
	require_once 'functions.php';
	require_once 'functions.php'; 

	$featuredCourses = [
		[
			"title" => "Web Development",
			"description" => "Learn HTML and CSS.",
			"image" => "https://i.pinimg.com/736x/d7/ac/e2/d7ace2e298d87898f9459a1c62637408.jpg",
			"alt" => "Laptop with code",
			"category" => ["Level" => "Beginner", "Length" => 6]
		],
		[
			"title" => "Java",
			"description" => "Learn classes and objects.",
			"image" => "https://i.pinimg.com/1200x/e8/48/c0/e848c0a3366e0f1df2eda1bd4162c566.jpg",
			"alt" => "Laptop with coffee",
			"category" => ["Level" => "Intermediate", "Length" => 8]
		],
		[
			"title" => "Maths",
			"description" => "Practice logic and algebra.",
			"image" => "https://i.pinimg.com/1200x/93/b8/03/93b8035a8e331c707943c171865cbb12.jpg",
			"alt" => "Textbook",
			"category" => ["Level" => "Beginner", "Length" => 5]
		]
	];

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
			<a href="#media">Media</a>
			<a href="#news">Announcement</a>
		</nav>
	</header>

	<div class="layout">
		<main>
			<section id="courses">
				<h2>Courses</h2>
				<div class="cards">
					<?php foreach ($featuredCourses as $course): ?>
					<article>
						<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
						<h3><?= $course["title"] ?></h3>
						<p><?= $course["description"] ?></p>
						<span><?= $course["category"]["Level"] ?> - <?= formatDuration($course["category"]["Length"]) ?></span>
					</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="beginner">
				<h2>Beginner Courses</h2>
				<div class="cards">
					<?php foreach ($beginnerCourses as $course): ?>
					<article>
						<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
						<h3><?= $course["title"] ?></h3>
						<p><?= $course["description"] ?></p>
						<span><?= $course["category"]["Level"] ?> - <?= formatDuration($course["category"]["Length"]) ?></span>
					</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section id="glance">
				<h2>Course at a glance</h2>
				<ul>
					<?php foreach ($courseSummaries as $summary): ?>
					<li><?= $summary ?></li>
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
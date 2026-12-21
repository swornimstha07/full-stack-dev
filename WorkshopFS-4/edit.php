<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// load the old course
$stmt = $pdo->prepare('SELECT * FROM Course WHERE CourseID = ?');
$stmt->execute([$id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT * FROM CourseLevel')->fetchAll();

$errors = [];
$title       = $course['Title'];
$description = $course['Description'] ?? '';
$image       = $course['Image'] ?? '';
$weeks       = $course['Weeks'];
$level       = $course['LevelID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $image       = trim($_POST['image']);
    $weeks       = trim($_POST['weeks']);
    $level       = $_POST['level'];

    if ($title === '' || strlen($title) > 100) {
        $errors[] = 'Title is required (max 100 letters).';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Weeks must be a whole number.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE Course
             SET Title = ?, Description = ?, Image = ?, Weeks = ?, LevelID = ?
             WHERE CourseID = ?'
        );
        $stmt->execute([$title, $description, $image, $weeks, $level, $id]);
        header('Location: index.php');
        exit;
    }
}
?>

<?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form method="post">
    Title: <input name="title" value="<?= htmlspecialchars($title) ?>"><br>
    Description: <input name="description" value="<?= htmlspecialchars($description) ?>"><br>
    Image link: <input name="image" value="<?= htmlspecialchars($image) ?>"><br>
    Weeks: <input name="weeks" value="<?= htmlspecialchars($weeks) ?>"><br>

    Level:
    <select name="level">
        <?php foreach ($levels as $l): ?>
            <option value="<?= $l['LevelID'] ?>" <?= $l['LevelID'] == $level ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['LevelDifficulty']) ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <button type="submit">Save changes</button>
</form>
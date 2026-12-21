<?php
require 'connect.php';

// levels for the dropdown (no user input, so query() is safe)
$levels = $pdo->query('SELECT * FROM CourseLevel')->fetchAll();

$errors = [];
$title = $description = $image = $weeks = $level = '';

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
    if ($level === '') {
        $errors[] = 'Please choose a level.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Course (Title, Description, Image, Weeks, LevelID)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$title, $description, $image, $weeks, $level]);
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
        <option value="">Choose...</option>
        <?php foreach ($levels as $l): ?>
            <option value="<?= $l['LevelID'] ?>" <?= $l['LevelID'] == $level ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['LevelDifficulty']) ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <button type="submit">Add</button>
</form>
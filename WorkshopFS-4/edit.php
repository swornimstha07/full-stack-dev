<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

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
$weeks       = $course['Weeks'];
$level       = $course['LevelID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $weeks       = trim($_POST['weeks']);
    $level       = $_POST['level'];

    if ($title === '' || strlen($title) > 100) {
        $errors[] = 'Title is required (max 100 letters).';
    }
    if (filter_var($weeks, FILTER_VALIDATE_INT) === false) {
        $errors[] = 'Weeks must be a whole number.';
    }

    // ---- Step 2: check the file ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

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
    }

    // ---- move the file ----
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // ---- Step 3: save to the database ----
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title, Description = :description,
                     Image = COALESCE(:image, Image),
                     Weeks = :weeks, LevelID = :level
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'image'       => $imageFile, // NULL keeps the current image
                'weeks'       => $weeks,
                'level'       => $level,
                'id'          => $id,
            ]);

            // remove the old file after the new one is saved
            if ($imageFile !== null && !empty($course['Image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($course['Image']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>

<?php foreach ($errors as $error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    Title: <input name="title" value="<?= htmlspecialchars($title) ?>"><br>
    Description: <input name="description" value="<?= htmlspecialchars($description) ?>"><br>
    Weeks: <input name="weeks" value="<?= htmlspecialchars($weeks) ?>"><br>

    Level:
    <select name="level">
        <?php foreach ($levels as $l): ?>
            <option value="<?= $l['LevelID'] ?>" <?= $l['LevelID'] == $level ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['LevelDifficulty']) ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp"><br>
    <small>Leave empty to keep the current image.</small><br>

    <button type="submit">Save changes</button>
</form>
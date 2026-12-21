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

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM Course WHERE CourseID = ?');
        $stmt->execute([$id]);

        // delete the image file after the DELETE worked
        if (!empty($course['Image'])) {
            $path = __DIR__ . '/uploads/' . basename($course['Image']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $error = 'This record could not be deleted.';
    }
}
?>

<p><?= htmlspecialchars($error) ?></p>

<p>Delete <strong><?= htmlspecialchars($course['Title']) ?></strong>?</p>

<form method="post">
    <button type="submit">Yes, delete</button>
    <a href="index.php">Cancel</a>
</form>
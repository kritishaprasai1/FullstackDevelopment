
<?php

require __DIR__ . '/connect.php';

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, course_name
     FROM courses
     WHERE course_id = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {

    try {

        $delete = $pdo->prepare(
            'DELETE FROM courses WHERE course_id = :id'
        );

        $delete->execute(['id' => $id]);

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());
        $error = 'This course could not be deleted.';

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<main class="container section-spacing">

    <h2>Delete Course</h2>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($course['course_name']) ?></strong>?
    </p>

    <form method="post">

        <input
            type="hidden"
            name="id"
            value="<?= (int) $course['course_id'] ?>"
        >

        <button type="submit" name="confirm_delete" value="1">
            Yes, Delete
        </button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>

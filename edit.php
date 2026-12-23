
<?php

require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, course_name, category, description, image_url
     FROM courses
     WHERE course_id = :id'
);

$stmt->execute(['id' => $id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$courseName = $course['course_name'];
$category = $course['category'];
$description = $course['description'] ?? '';
$imageUrl = $course['image_url'] ?? '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['course_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? '');

    if ($courseName === '') {
        $errors[] = 'Course name is required.';
    }

    if ($category === '') {
        $errors[] = 'Category is required.';
    }

    if (!$errors) {

        $stmt = $pdo->prepare(
            'UPDATE courses
             SET course_name = :course_name,
                 category = :category,
                 description = :description,
                 image_url = :image_url
             WHERE course_id = :id'
        );

        $stmt->execute([
            'course_name' => $courseName,
            'category' => $category,
            'description' => $description,
            'image_url' => $imageUrl,
            'id' => $id
        ]);

        header('Location: index.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">
    <div class="container header-container">
        <a href="index.php" class="brand">
            <h1>📚 LearnHub</h1>
        </a>
    </div>
</header>

<main class="container section-spacing">

    <h2>Edit Course</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post">

        <label for="course_name">Course Name</label>
        <input
            type="text"
            id="course_name"
            name="course_name"
            value="<?= htmlspecialchars($courseName) ?>"
            required
        >

        <label for="category">Category</label>
        <input
            type="text"
            id="category"
            name="category"
            value="<?= htmlspecialchars($category) ?>"
            required
        >

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
        ><?= htmlspecialchars($description) ?></textarea>

        <label for="image_url">Image URL or Image Path</label>
        <input
            type="text"
            id="image_url"
            name="image_url"
            value="<?= htmlspecialchars($imageUrl) ?>"
        >

        <button type="submit">Save Changes</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>


<?php

require __DIR__ . '/connect.php';

$errors = [];

$courseName = '';
$category = '';
$description = '';
$imageUrl = '';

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
            'INSERT INTO courses
            (course_name, category, description, image_url)
            VALUES (:course_name, :category, :description, :image_url)'
        );

        $stmt->execute([
            'course_name' => $courseName,
            'category' => $category,
            'description' => $description,
            'image_url' => $imageUrl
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
    <title>Add Course | LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">
    <div class="container header-container">
        <a href="index.php" class="brand">
            <h1>📚 LearnHub</h1>
        </a>

        <nav class="main-nav">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container section-spacing">

    <h2>Add a New Course</h2>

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

        <button type="submit">Add Course</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>


<?php

// Connect to the database
function connectDatabase() {

    $host = "localhost";
    $dbname = "learnhub";
    $username = "root";
    $password = "";

    try {

        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;

    } catch (PDOException $e) {

        die("Database connection failed: " . $e->getMessage());

    }
}


// Get all courses
function getCourses($pdo) {

    $sql = "SELECT * FROM courses";

    $statement = $pdo->query($sql);

    return $statement->fetchAll(PDO::FETCH_ASSOC);

}


// Get all learning resources
function getResources($pdo) {

    $sql = "SELECT learning_resources.*, courses.course_name
            FROM learning_resources
            INNER JOIN courses
            ON learning_resources.course_id = courses.course_id";

    $statement = $pdo->query($sql);

    return $statement->fetchAll(PDO::FETCH_ASSOC);

}


// Get all announcements
function getAnnouncements($pdo) {

    $sql = "SELECT * FROM announcements
            ORDER BY announcement_date ASC";

    $statement = $pdo->query($sql);

    return $statement->fetchAll(PDO::FETCH_ASSOC);

}


// Filter courses by category
function getCoursesByCategory($courses, $category) {

    $filteredCourses = [];

    foreach ($courses as $course) {

        if (strtolower($course['category']) === strtolower($category)) {

            $filteredCourses[] = $course;

        }

    }

    return $filteredCourses;

}


// Count total courses
function getTotalCourses($courses) {

    return count($courses);

}


// Count total resources
function getTotalResources($resources) {

    return count($resources);

}


// Get course names
function getCourseNames($courses) {

    $courseNames = [];

    foreach ($courses as $course) {

        $courseNames[] = $course['course_name'];

    }

    return $courseNames;

}

?>

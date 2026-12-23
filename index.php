
<?php

require_once 'functions.php';

// Connect to database
$pdo = connectDatabase();

// Get information from database
$courses = getCourses($pdo);
$resources = getResources($pdo);
$announcements = getAnnouncements($pdo);

// Get totals
$totalCourses = getTotalCourses($courses);
$totalResources = getTotalResources($resources);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnHub | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- HEADER -->

    <header class="site-header" id="home">

        <div class="container header-container">

            <a href="#home" class="brand">

                <span class="brand-icon">📚</span>

                <div>
                    <h1>LearnHub</h1>
                    <p>Learn Today, Lead Tomorrow</p>
                </div>

            </a>

            <nav class="main-nav">

                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#announcements">News</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>

            </nav>

        </div>

    </header>


    <!-- HERO SECTION -->

    <section class="hero">

        <div class="container hero-container">

            <div class="hero-content">

                <span class="eyebrow">
                    YOUR LEARNING JOURNEY STARTS HERE
                </span>

                <h2>
                    Discover Knowledge.
                    <br>
                    Build Your <span>Future.</span>
                </h2>

                <p>
                    Explore quality educational resources,
                    online courses and study materials
                    designed to help you achieve academic success.
                </p>

                <div class="hero-buttons">

                    <a href="#courses" class="btn btn-primary">
                        Explore Courses →
                    </a>

                    <a href="#resources" class="btn btn-outline">
                        Browse Resources
                    </a>

                </div>

            </div>

        </div>

    </section>


    <!-- MAIN CONTENT -->

    <div class="container main-layout">

        <main>

            <!-- INTRODUCTION -->

            <section class="intro section-spacing">

                <span class="section-label">
                    WELCOME TO LEARNHUB
                </span>

                <h2>Everything You Need to Learn in One Place</h2>

                <p>
                    LearnHub is a student-focused educational platform
                    providing easy access to academic resources,
                    learning materials and multimedia tutorials.
                </p>

                <p>
                    Total Courses: <?php echo $totalCourses; ?>
                </p>

                <p>
                    Total Resources: <?php echo $totalResources; ?>
                </p>

            </section>


            <!-- COURSES SECTION -->

            <section class="section-spacing" id="courses">

                <div class="section-heading">

                    <div>

                        <span class="section-label">
                            EXPLORE AND LEARN
                        </span>

                        <h2>Popular Courses</h2>

                    </div>

                </div>


                <div class="course-grid">

                    <?php foreach ($courses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?php echo htmlspecialchars($course['image_url'] ?? ''); ?>"
                                alt="<?php echo htmlspecialchars($course['course_name']); ?>"
                            >

                            <div class="card-content">

                                <span class="course-category">

                                    <?php
                                    echo htmlspecialchars($course['category']);
                                    ?>

                                </span>

                                <h3>

                                    <?php
                                    echo htmlspecialchars($course['course_name']);
                                    ?>

                                </h3>

                                <p>

                                    <?php
                                    echo htmlspecialchars($course['description']);
                                    ?>

                                </p>

                                <a href="#resources">
                                    Explore course →
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- RESOURCES SECTION -->

            <section class="section-spacing" id="resources">

                <div class="section-heading">

                    <div>

                        <span class="section-label">
                            STUDY SMARTER
                        </span>

                        <h2>Learning Resources</h2>

                    </div>

                </div>


                <div class="resource-grid">

                    <?php foreach ($resources as $resource): ?>

                        <article class="resource-card">

                            <div class="resource-icon">📚</div>

                            <h3>

                                <?php
                                echo htmlspecialchars($resource['resource_title']);
                                ?>

                            </h3>

                            <p>

                                <?php
                                echo htmlspecialchars($resource['description'] ?? '');
                                ?>

                            </p>

                            <p>

                                <strong>Course:</strong>

                                <?php
                                echo htmlspecialchars($resource['course_name']);
                                ?>

                            </p>

                            <p>

                                <strong>Type:</strong>

                                <?php
                                echo htmlspecialchars($resource['resource_type']);
                                ?>

                            </p>

                            <a
                                href="<?php echo htmlspecialchars($resource['resource_url'] ?? '#'); ?>"
                                target="_blank"
                                rel="noopener"
                            >
                                Start learning →
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- STUDY TIPS -->

            <section class="study-banner section-spacing">

                <div>

                    <span class="section-label">
                        STUDENT SUCCESS
                    </span>

                    <h2>Small Steps, Big Achievements</h2>

                    <p>
                        Consistent learning and regular practice
                        are the keys to academic success.
                    </p>

                </div>

                <div class="study-tip">

                    <span>🎯</span>

                    <h3>Set Goals</h3>

                    <p>Create achievable daily learning targets.</p>

                </div>

                <div class="study-tip">

                    <span>📅</span>

                    <h3>Stay Organized</h3>

                    <p>Manage your study time effectively.</p>

                </div>

                <div class="study-tip">

                    <span>💡</span>

                    <h3>Keep Practicing</h3>

                    <p>Practice regularly to strengthen your skills.</p>

                </div>

            </section>


        </main>


        <!-- SIDEBAR -->

        <aside class="sidebar">

            <section class="sidebar-card" id="announcements">

                <span class="section-label">
                    LATEST UPDATES
                </span>

                <h2>Announcements</h2>


                <?php foreach ($announcements as $announcement): ?>

                    <article class="announcement">

                        <span class="announcement-date">

                            <?php

                            echo htmlspecialchars(
                                date(
                                    "M d, Y",
                                    strtotime($announcement['announcement_date'])
                                )
                            );

                            ?>

                        </span>

                        <h3>

                            <?php
                            echo htmlspecialchars($announcement['title']);
                            ?>

                        </h3>

                        <p>

                            <?php
                            echo htmlspecialchars($announcement['description'] ?? '');
                            ?>

                        </p>

                    </article>

                <?php endforeach; ?>


            </section>


            <section class="sidebar-card">

                <span class="section-label">
                    QUICK ACCESS
                </span>

                <h2>Quick Links</h2>

                <ul class="quick-links">

                    <li><a href="#courses">📚 Browse Courses</a></li>

                    <li><a href="#resources">📄 Study Materials</a></li>

                    <li><a href="#announcements">📢 Announcements</a></li>

                    <li><a href="#contact">✉ Contact Us</a></li>

                </ul>

            </section>


            <section class="sidebar-quote">

                <span>❝</span>

                <p>
                    Education is the most powerful weapon
                    which you can use to change the world.
                </p>

                <strong>— Nelson Mandela</strong>

            </section>

        </aside>

    </div>


    <!-- FOOTER -->

    <footer class="site-footer" id="contact">

        <div class="container">

            <div class="footer-grid">

                <section class="footer-about">

                    <h2>📚 LearnHub</h2>

                    <p>
                        Empowering students through accessible
                        educational resources and quality learning materials.
                    </p>

                </section>


                <section>

                    <h3>Explore</h3>

                    <ul>

                        <li><a href="#home">Home</a></li>

                        <li><a href="#courses">Courses</a></li>

                        <li><a href="#resources">Resources</a></li>

                    </ul>

                </section>


                <section>

                    <h3>Useful Links</h3>

                    <ul>

                        <li>
                            <a href="https://www.w3schools.com/">
                                W3Schools
                            </a>
                        </li>

                        <li>
                            <a href="https://developer.mozilla.org/">
                                MDN Web Docs
                            </a>
                        </li>

                        <li>
                            <a href="https://github.com/">
                                GitHub
                            </a>
                        </li>

                    </ul>

                </section>


                <section>

                    <h3>Contact Information</h3>

                    <p>Email: support@learnhub.example</p>

                    <p>Location: Kathmandu, Nepal</p>

                    <p>Student Learning Community</p>

                </section>

            </div>


            <div class="footer-bottom">

                <p>
                    &copy; 2026 LearnHub. All rights reserved.
                </p>

                <a href="#home">Back to top ↑</a>

            </div>

        </div>

    </footer>

</body>

</html>

<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/course-data.php';
$rows = $pdo->query('SELECT c.*, cat.category_name FROM courses c JOIN course_categories cat ON cat.category_id = c.category_id ORDER BY c.course_id')->fetchAll();
$featuredCourses = [];
foreach ($rows as $row) {
    $featuredCourses[] = [
        'id' => $row['course_id'], 'title' => $row['course_title'], 'description' => $row['description'],
        'image' => $row['image_url'], 'alt' => $row['image_alt'],
        'category' => ['Name' => $row['category_name'], 'Level' => $row['level'], 'Length' => $row['duration_weeks'] . ' weeks']
    ];
}
$beginnerCourses = getCoursesByLevel($featuredCourses, 'Beginner');
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub | Learn Without Limits</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <a href="#home" class="logo">Learn<span>Hub</span></a>

        <nav class="nav-links">
            <a href="#home">Home</a>
            <a href="courses.php">Courses</a>
            <a href="resources.php">Resources</a>
            <a href="#media">Learning Media</a>
            <a href="#about">About</a>
        </nav>

        <a href="courses.php" class="header-button">Start Learning</a>
    </header>

    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div class="hero-content">
            <span class="eyebrow">WELCOME TO LEARNHUB</span>

            <h1>Discover a Better Way to <span>Learn</span></h1>

            <p>
                Build your knowledge, develop new skills, and explore
                exciting learning opportunities. Everything you need
                to grow is in one place.
            </p>

            <div class="hero-buttons">
                <a href="#courses" class="primary-button">Explore Courses</a>
                <a href="resources.php" class="secondary-button">Explore Resources</a>
            </div>

            <div class="hero-features">
                <span>✓ Easy to use</span>
                <span>✓ Learn at your pace</span>
                <span>✓ Free resources</span>
            </div>
        </div>

        <div class="hero-image">
            <img
                src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=1000"
                alt="Books and study materials"
            >

            <div class="image-label">
                <span class="label-icon">✦</span>
                <div>
                    <strong>Keep Learning</strong>
                    <small>Your journey starts here</small>
                </div>
            </div>
        </div>
    </section>

    <!-- COURSES: generated from the PHP array -->
    <section class="section" id="courses"><div class="section-heading"><span class="eyebrow">WHAT YOU CAN LEARN</span><h2>Explore Our Courses</h2><p>Develop valuable skills with our learning topics.</p></div><?php if (isset($_GET['added'])): ?><p class="course-notice">Course added successfully.</p><?php endif; ?><div class="course-section-actions"><a href="add.php" id="open-add-course" class="primary-button">Add Course</a></div><div class="course-container">
    <?php foreach ($featuredCourses as $course): ?><article class="course-card"><img class="course-image" onerror="this.onerror=null;this.src='course-placeholder.svg'" src="<?= htmlspecialchars($course["image"] ?: "course-placeholder.svg", ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($course["alt"], ENT_QUOTES, "UTF-8") ?>"><span class="card-category"><?= htmlspecialchars(strtoupper($course["category"]["Name"]), ENT_QUOTES, "UTF-8") ?> · <?= htmlspecialchars($course["category"]["Level"], ENT_QUOTES, "UTF-8") ?></span><h3><?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?></h3><p><?= htmlspecialchars($course["description"], ENT_QUOTES, "UTF-8") ?></p><a href="courses.php" class="card-link">Explore courses <span>→</span></a>
    <div class="course-actions">
      <a class="card-link" href="edit.php?id=<?= (int)$course['id'] ?>">Edit</a>
      <a class="card-link" href="delete.php?id=<?= (int)$course['id'] ?>">Delete</a>
    </div></article><?php endforeach; ?>
    </div></section>
    <section class="section summary-section" id="beginner-courses"><div class="section-heading"><span class="eyebrow">START HERE</span><h2>Beginner Courses</h2><p>Courses designed for learners who are just getting started.</p></div><div class="course-container">
    <?php foreach ($beginnerCourses as $course): ?><article class="course-card"><img class="course-image" onerror="this.onerror=null;this.src='course-placeholder.svg'" src="<?= htmlspecialchars($course["image"] ?: "course-placeholder.svg", ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($course["alt"], ENT_QUOTES, "UTF-8") ?>"><span class="card-category"><?= htmlspecialchars(strtoupper($course["category"]["Name"]), ENT_QUOTES, "UTF-8") ?></span><h3><?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?></h3><p><?= htmlspecialchars($course["description"], ENT_QUOTES, "UTF-8") ?></p><span class="course-duration"><?= htmlspecialchars(formatDuration((int)$course["category"]["Length"]), ENT_QUOTES, "UTF-8") ?></span>
    <div class="course-actions">
      <a class="card-link" href="edit.php?id=<?= (int)$course['id'] ?>">Edit</a>
      <a class="card-link" href="delete.php?id=<?= (int)$course['id'] ?>">Delete</a>
    </div></article><?php endforeach; ?>
    </div></section>
    <section class="section course-overview"><div class="overview-card"><span class="eyebrow">COURSE AT A GLANCE</span><h2>Plan Your Learning</h2><ul class="course-summary-list"><?php foreach ($courseSummaries as $summary): ?><li><?= htmlspecialchars($summary, ENT_QUOTES, "UTF-8") ?></li><?php endforeach; ?></ul><p class="total-study-time">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks), ENT_QUOTES, "UTF-8") ?></p></div></section>
    <!-- RESOURCES -->
    <section class="section resources-section" id="resources">
        <div class="section-heading">
            <span class="eyebrow">LEARNING MATERIALS</span>
            <h2>Resources to Help You Grow</h2>
            <p>Choose the learning materials that work best for you.</p>
        </div>

        <div class="resource-container">

            <div class="resource-card">
                <div class="resource-icon">📚</div>
                <h3>Study Notes</h3>
                <p>
                    Read useful notes, explanations and study
                    materials to understand important topics.
                </p>
                <a href="#about">Learn more →</a>
            </div>

            <div class="resource-card">
                <div class="resource-icon">▶</div>
                <h3>Video Lessons</h3>
                <p>
                    Watch educational videos and learn
                    difficult concepts through visual examples.
                </p>
                <a href="#media">Watch videos →</a>
            </div>

            <div class="resource-card">
                <div class="resource-icon">🎧</div>
                <h3>Audio Lessons</h3>
                <p>
                    Listen to educational lessons and improve
                    your learning experience.
                </p>
                <a href="#audio">Listen now →</a>
            </div>

        </div>
    </section>

    <!-- MULTIMEDIA -->
    <section class="section media-section" id="media">
        <div class="section-heading">
            <span class="eyebrow">LEARN DIFFERENTLY</span>
            <h2>Multimedia Learning</h2>
            <p>Watch educational videos and listen to useful lessons.</p>
        </div>

        <div class="media-layout">

            <!-- VIDEO -->
            <div class="media-box">
                <div class="media-title">
                    <div>
                        <span class="media-tag">VIDEO LESSON</span>
                        <h3>Expand Your Knowledge</h3>
                    </div>
                    <span class="media-symbol">▶</span>
                </div>

                <div class="video-frame">
                    <iframe
                        src="https://www.youtube.com/embed/fLeJJPxua3E"
                        title="Educational video lesson"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>
                </div>

                <p class="media-description">
                    Watch and learn through engaging educational content.
                </p>
            </div>

            <!-- AUDIO -->
            <div class="media-box audio-box" id="audio">
                <div class="media-title">
                    <div>
                        <span class="media-tag">AUDIO LESSON</span>
                        <h3>Listen and Learn</h3>
                    </div>
                    <span class="media-symbol">♫</span>
                </div>

                <div class="audio-illustration">
                    <div class="audio-circle">♫</div>
                    <div class="sound-bars">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <p>LEARNHUB AUDIO CLASSROOM</p>
                </div>

                <div class="audio-content">
                    <span class="audio-label">ENGLISH LESSON · 1 TOPIC</span>
                    <h4>The Importance of Education</h4>

                    <p id="lessonText">
                        Education is one of the most important parts
                        of our lives. It helps us gain knowledge,
                        develop new skills, and understand the world
                        around us.

                        Through education, we learn how to solve
                        problems, communicate with others, and make
                        better decisions.

                        Learning is a lifelong process. We should
                        continue learning every day because knowledge
                        helps us build a better future.
                    </p>

                    <div class="audio-controls">
                        <button class="play-button" id="playButton" onclick="playLesson()">
                            ▶ Play Audio
                        </button>

                        <button class="control-button" onclick="pauseLesson()">
                            ⏸ Pause
                        </button>

                        <button class="control-button" onclick="stopLesson()">
                            ■ Stop
                        </button>
                    </div>

                    <p id="audioStatus" class="audio-status" aria-live="polite">
                        Ready to play your lesson.
                    </p>

                    <p class="audio-note">
                        Audio is generated directly by your browser.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- STUDY TIPS -->
    <section class="section study-section" id="about">
        <div class="section-heading">
            <span class="eyebrow">STUDY SMARTER</span>
            <h2>Improve Your Learning</h2>
            <p>Small habits can make a big difference in your education.</p>
        </div>

        <div class="study-layout">

            <div class="study-tips">
                <h3>Effective Study Tips</h3>
                <p class="study-intro">
                    Follow these simple habits to make your learning
                    more effective.
                </p>

                <div class="tip">
                    <div class="tip-number">01</div>
                    <div>
                        <h4>Create a Study Schedule</h4>
                        <p>Plan your study time and follow a regular routine.</p>
                    </div>
                </div>

                <div class="tip">
                    <div class="tip-number">02</div>
                    <div>
                        <h4>Take Useful Notes</h4>
                        <p>Write down important information to remember what you learn.</p>
                    </div>
                </div>

                <div class="tip">
                    <div class="tip-number">03</div>
                    <div>
                        <h4>Use Different Learning Methods</h4>
                        <p>Watch videos, listen to audio and read study materials.</p>
                    </div>
                </div>

                <div class="tip">
                    <div class="tip-number">04</div>
                    <div>
                        <h4>Practise Regularly</h4>
                        <p>Practise what you learn to improve your skills.</p>
                    </div>
                </div>
            </div>

            <aside class="sidebar">
                <div class="sidebar-icon">✦</div>
                <span class="eyebrow">WHY LEARNHUB?</span>
                <h3>Your Learning Journey Starts Here</h3>

                <p>
                    LearnHub brings useful learning materials together
                    in one place to make education simple and accessible.
                </p>

                <ul>
                    <li>Easy-to-use learning platform</li>
                    <li>Helpful educational resources</li>
                    <li>Video and audio lessons</li>
                    <li>Study tips and guidance</li>
                    <li>Learn at your own pace</li>
                </ul>

                <a href="#courses" class="sidebar-link">Start exploring →</a>
            </aside>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div>
                <a href="#home" class="logo footer-logo">Learn<span>Hub</span></a>
                <p>Learn more. Grow more. Achieve more.</p>
            </div>

            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="courses.php">Courses</a>
                <a href="resources.php">Resources</a>
                <a href="#media">Learning Media</a>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2026 LearnHub. All Rights Reserved.</p>
            <p>Designed for learners everywhere.</p>
        </div>
    </footer>

    <!-- AUDIO JAVASCRIPT -->
    <script>
        let currentSpeech = null;

        function playLesson() {
            if (!("speechSynthesis" in window)) {
                document.getElementById("audioStatus").textContent =
                    "Your browser does not support audio playback.";
                return;
            }

            const status = document.getElementById("audioStatus");

            if (window.speechSynthesis.paused) {
                window.speechSynthesis.resume();
                status.textContent = "Playing your lesson...";
                return;
            }

            if (window.speechSynthesis.speaking) {
                return;
            }

            const lessonText =
                document.getElementById("lessonText").innerText;

            currentSpeech = new SpeechSynthesisUtterance(lessonText);

            currentSpeech.lang = "en-US";
            currentSpeech.rate = 0.9;
            currentSpeech.pitch = 1;
            currentSpeech.volume = 1;

            currentSpeech.onstart = function () {
                status.textContent = "Playing your lesson...";
                document.getElementById("playButton").textContent = "▶ Playing";
            };

            currentSpeech.onend = function () {
                status.textContent = "Lesson completed. Great work!";
                document.getElementById("playButton").textContent = "▶ Play Again";
            };

            currentSpeech.onerror = function () {
                status.textContent = "Audio could not be played. Please try again.";
                document.getElementById("playButton").textContent = "▶ Play Audio";
            };

            window.speechSynthesis.speak(currentSpeech);
        }

        function pauseLesson() {
            if (window.speechSynthesis.speaking &&
                !window.speechSynthesis.paused) {

                window.speechSynthesis.pause();

                document.getElementById("audioStatus").textContent =
                    "Lesson paused.";

                document.getElementById("playButton").textContent =
                    "▶ Resume Audio";
            }
        }

        function stopLesson() {
            window.speechSynthesis.cancel();

            document.getElementById("audioStatus").textContent =
                "Lesson stopped. Press Play Audio to start again.";

            document.getElementById("playButton").textContent =
                "▶ Play Audio";
        }

        window.addEventListener("beforeunload", function () {
            window.speechSynthesis.cancel();
        });
    </script>


<?php
$inModal = true;
$categories = courseCategories($pdo);
$values = courseValues([]);
$heading = 'Add course';
$button = 'Add course';
?>
<dialog id="add-course-dialog" class="course-dialog">
  <div class="dialog-heading"><h2>Add Course</h2><button type="button" id="close-add-course" aria-label="Close">×</button></div>
  <?php require __DIR__ . '/course-fields.php'; ?>
</dialog>
<script>
const dialog = document.getElementById('add-course-dialog');
document.getElementById('open-add-course').addEventListener('click', function(event) {
  if (typeof dialog.showModal === 'function') { event.preventDefault(); dialog.showModal(); }
});
document.getElementById('close-add-course').addEventListener('click', () => dialog.close());
</script>
</body>
</html>


<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
// Filter on a real field: whether the course has an image (fixed safe values)
if ($filter === 'with') {
    $where[] = "(m.CourseImage IS NOT NULL AND m.CourseImage <> '')";
} elseif ($filter === 'without') {
    $where[] = "(m.CourseImage IS NULL OR m.CourseImage = '')";
} else {
    $filter = '';
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.CourseTitle, m.CourseDescription, m.CourseImage'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Learning Resource Platform</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>

    <header>
        <h1>SLRC</h1>
        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#media">Media Lab</a>
            <a href="#materials">Study Materials</a>
            <a href="add.php">Add Course</a>
        </nav>
    </header>

    <div class="page-layout">
        <aside>
            <h2>Study Tip</h2>
            <p>Study for 25 minutes, then rest for 5.</p>
        </aside>

        <main>

            <section id="home" class="hero">
                <div class="hero-text">
                    <h2>Student Learning Resource Centre</h2>
                    <p>Learn HTML, CSS and Python with free tutorials, videos, audio lessons and cheat sheets, all in one place.</p>
                    <a class="button" href="#courses">Get Started</a>
                </div>
            </section>

            <section id="courses">
                <h2>Courses</h2>

                <form method="get" action="index.php#courses">
                    <input type="search" name="q" placeholder="Search"
                           value="<?= htmlspecialchars($search) ?>">
                    <select name="filter">
                        <option value="">All</option>
                        <option value="with" <?= $filter === 'with' ? 'selected' : '' ?>>With image</option>
                        <option value="without" <?= $filter === 'without' ? 'selected' : '' ?>>Without image</option>
                    </select>
                    <button type="submit">Search</button>
                    <a href="index.php#courses">Reset</a>
                </form>

                <div class="cards">
                <?php if (!$rows): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <?php foreach ($rows as $row): ?>
                    <article class="card">
                        <?php if (!empty($row['CourseImage'])): ?>
                            <?php
                            $img = $row['CourseImage'];
                            $src = preg_match('#^https?://#i', $img)
                                ? $img
                                : 'uploads/' . rawurlencode($img);
                            ?>
                            <img src="<?= htmlspecialchars($src) ?>" alt="">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($row['CourseTitle']) ?></h3>
                        <p><?= htmlspecialchars($row['CourseDescription'] ?? '') ?></p>
                        <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                    </article>
                <?php endforeach; ?>
                </div>

                <div class="pagination">
                <?php
                for ($i = 1; $i <= $totalPages; $i++) {
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }
                    $url = 'index.php?' . http_build_query($linkParams) . '#courses';
                    echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
                }
                ?>
                </div>
            </section>

            <section id="media">
                <h2>Media Lab</h2>

                <figure>
                    <img class="small" src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python logo">
                    <figcaption>Figure 1: Python, one of the languages you can learn here.</figcaption>
                </figure>

                <h3>Video Lesson</h3>
                <video controls>
                    <source src="workshop.mp4" type="video/mp4">
                </video>

                <h3>Audio Lesson</h3>
                <audio controls>
                    <source src="Workshop.mp3" type="audio/mpeg">
                    Your browser does not support the audio tag.
                </audio>

                <h3>Video Tutorials on YouTube</h3>
                <ul>
                    <li><a href="https://www.youtube.com/live/r3ld_QDWjNg">HTML5 Tutorial</a></li>
                    <li><a href="https://youtu.be/Q33KBiDriJY">Web Development Tutorial</a></li>
                    <li><a href="https://youtu.be/XKHEtdqhLK8">Python Tutorial</a></li>
                </ul>
            </section>

            <section id="materials">
                <h2>Lecture Notes Cheatsheets</h2>
                <div class="materials-row">
                    <article class="material">
                        <h3>Web Development</h3>
                        <ul>
                            <li><a href="https://web.stanford.edu/group/csp/cs21/htmlcheatsheet.pdf">HTML Cheat Sheet</a></li>
                            <li><a href="https://web.stanford.edu/group/csp/cs21/csscheatsheet.pdf">CSS Cheat Sheet</a></li>
                        </ul>
                    </article>
                    <article class="material">
                        <h3>Python</h3>
                        <ul>
                            <li><a href="https://realpython.com/cheatsheets/python/">Python Cheat Sheet</a></li>
                        </ul>
                    </article>
                </div>
            </section>

        </main>

    </div>

    <footer>
        <div class="footer-grid">
            <p>SLRC</p>
            <p>tester@example.com</p>
        </div>
    </footer>

</body>
</html>
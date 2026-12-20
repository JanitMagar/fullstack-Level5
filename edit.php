<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseTitle, CourseDescription, CourseImage
     FROM Courses WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$title = $record['CourseTitle'];
$description = $record['CourseDescription'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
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
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseTitle = :title,
                     CourseDescription = :description,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile, // NULL keeps the current image
                'id' => $id,
            ]);
            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($record['CourseImage']);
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

// Current image: an uploaded file or an older external link
$currentImage = $record['CourseImage'] ?? '';
$currentSrc = '';
if ($currentImage !== '') {
    $currentSrc = preg_match('#^https?://#i', $currentImage)
        ? $currentImage
        : 'uploads/' . rawurlencode($currentImage);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <header>
        <h1>SLRC</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="add.php">Add Course</a>
        </nav>
    </header>

    <div class="page-layout">
        <main>
            <h2>Edit Course</h2>

            <?php if ($errors): ?>
                <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">
                <label for="title">Title</label>
                <input type="text" id="title" name="title"
                       value="<?= htmlspecialchars($title) ?>">

                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

                <?php if ($currentSrc !== ''): ?>
                    <p>Current image:</p>
                    <img class="small" src="<?= htmlspecialchars($currentSrc) ?>" alt="">
                <?php endif; ?>

                <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                <input type="file" id="file" name="file"
                       accept="image/jpeg,image/png,image/webp">

                <button type="submit">Save changes</button>
            </form>
        </main>
    </div>

    <footer>
        <p>SLRC</p>
    </footer>
</body>
</html>
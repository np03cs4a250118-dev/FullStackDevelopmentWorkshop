<?php
require_once 'connect.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $Name = trim($_POST['name'] ?? '');
    $Description = trim($_POST['desc'] ?? '');
    $Level = trim($_POST['level'] ?? '');
    $Duration = trim($_POST['duration'] ?? '');

    if (empty($Name)) {
        $errors[] = "Name is empty";
    } elseif (empty($Description)) {
        $errors[] = "Description is empty";
    } elseif (empty($Level)) {
        $errors[] = "Level is empty";
    } elseif (empty($Duration)) {
        $errors[] = "Duration is empty";
    }

    $maxSize = 2 * 1024 * 1024;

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

            $stmt = $conn->prepare(
                'INSERT INTO Courses (CourseName, Description, Level, DurationWeeks, Image)
                 VALUES (:name, :description, :level, :duration, :image)'
            );

            $stmt->execute([
                'name' => $Name,
                'description' => $Description,
                'level' => $Level,
                'duration' => $Duration,
                'image' => $imageFile,
            ]);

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

<!DOCTYPE html>
<html>
<body>

<form action="add.php" method="post" enctype="multipart/form-data">

Name: <input type="text" name="name"><br>

Description: <input type="text" name="desc"><br>

Level: <input type="text" name="level"><br>

Duration: <input type="text" name="duration"><br>

<label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>

<input type="file" id="file" name="file"
       accept="image/jpeg,image/png,image/webp"><br>

<input type="submit">

</form>

<?php
foreach ($errors as $error) {
    echo "<p>" . htmlspecialchars($error) . "</p>";
}
?>

</body>
</html>

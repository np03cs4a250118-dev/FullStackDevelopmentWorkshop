
<?php
require_once 'connect.php';

$ID = $_GET['id'] ?? '';
$errors = [];
$record = null;

if (!empty($ID)) {
    $stmt = $conn->prepare("SELECT * FROM Courses WHERE CourseID = ?");
    $stmt->execute([$ID]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);
}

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
    } elseif (empty($ID) || !$record) {
        $errors[] = "ID is empty or course not found";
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
                'UPDATE Courses
                 SET CourseName = :name,
                     Description = :description,
                     Level = :level,
                     DurationWeeks = :duration,
                     Image = COALESCE(:image, Image)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'name' => $Name,
                'description' => $Description,
                'level' => $Level,
                'duration' => $Duration,
                'image' => $imageFile,
                'id' => $ID,
            ]);

            if ($imageFile !== null && !empty($record['Image'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['Image']);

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
?>

<!DOCTYPE html>
<html>
<body>

<form action="update.php?id=<?= htmlspecialchars($ID) ?>"
      method="post" enctype="multipart/form-data">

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

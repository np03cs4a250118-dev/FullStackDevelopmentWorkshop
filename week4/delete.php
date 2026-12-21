
<?php
require 'connect.php';

$ID = $_GET['id'] ?? '';

if (empty($ID)) {
    die("Empty ID");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['confirm'])) {

        try {

            $sql = "SELECT Image FROM Courses WHERE CourseID = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$ID]);
            $course = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$course) {
                die("Course not found");
            }

            $sql = "DELETE FROM Courses WHERE CourseID=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$ID]);

            if (!empty($course['Image'])) {

                $imagePath = __DIR__ . '/uploads/' . basename($course['Image']);

                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            header('Location: index.php');
            exit;

        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
        }

    } else {
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<h3>Are you sure you want to delete this course?</h3>

<form method="post">
    <input type="submit" name="confirm" value="Confirm Delete">
    <input type="submit" name="cancel" value="Cancel">
</form>

</body>
</html>

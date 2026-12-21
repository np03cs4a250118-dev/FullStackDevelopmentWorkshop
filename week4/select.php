
<?php

require_once 'connect.php';

try {

    $sql = "SELECT CourseID, CourseName, Description, Level, DurationWeeks FROM Courses";

    $result = $conn->query($sql);

    if ($result->rowCount() > 0) {

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {

            echo "Course ID: " . $row['CourseID'] . "<br>";
            echo "Course Name: " . $row['CourseName'] . "<br>";
            echo "Description: " . $row['Description'] . "<br>";
            echo "Level: " . $row['Level'] . "<br>";
            echo "Duration: " . $row['DurationWeeks'] . "<br><br>";

        }

    } else {
        echo "No records found";
    }

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>

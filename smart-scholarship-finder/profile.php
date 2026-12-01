<?php
include "db_connect.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST["fullname"];
    $college = $_POST["college"];
    $course = $_POST["course"];
    $year = $_POST["year"];
    $cgpa = $_POST["cgpa"];
    $income = $_POST["income"];
    $sql = "INSERT INTO profile (fullname, college, course, year, cgpa, income)
VALUES ('$fullname', '$college', '$course', '$year', '$cgpa', '$income')";

if (mysqli_query($conn, $sql)) {
    header("Location: dashboard.html");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}

}
?>
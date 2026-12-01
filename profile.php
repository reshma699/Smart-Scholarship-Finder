<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
    $college = mysqli_real_escape_string($conn, $_POST["college"]);
    $course = mysqli_real_escape_string($conn, $_POST["course"]);
    $year = mysqli_real_escape_string($conn, $_POST["year"]);
    $cgpa = mysqli_real_escape_string($conn, $_POST["cgpa"]);
    $income = mysqli_real_escape_string($conn, $_POST["income"]);

    $check = mysqli_query($conn, "SELECT * FROM profile WHERE fullname='$fullname'");

    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "UPDATE profile SET college='$college', course='$course', year='$year', cgpa='$cgpa', income='$income' WHERE fullname='$fullname'");
    } else {
        mysqli_query($conn, "INSERT INTO profile (fullname, college, course, year, cgpa, income) VALUES ('$fullname', '$college', '$course', '$year', '$cgpa', '$income')");
    }

    $_SESSION['fullname'] = $fullname;
    header("Location: dashboard.php");
    exit();
}
?>

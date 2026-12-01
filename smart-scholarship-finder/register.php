<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $password = $_POST["password"];
    $sql = "INSERT INTO users (`full name`, email, mobile, password)
VALUES ('$fullname', '$email', '$mobile', '$password')";

if (mysqli_query($conn, $sql)) {
    header("Location: login.html");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}

}
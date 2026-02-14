<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_number = trim($_POST['student_number']);
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $birthdate = $_POST['birthdate'];
    $phone_number = trim($_POST['phone_number']);

    if (empty($student_number) || empty($full_name)) {
        echo "Student number and full name are required.";
        exit();
    }

    $sql = "INSERT INTO students 
            (student_number, full_name, email, department, birthdate, phone_number)
            VALUES 
            ('$student_number', '$full_name', '$email', '$department', '$birthdate', '$phone_number')";

    if ($conn->query($sql) === TRUE) {
        echo "Student added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>

<?php
include './inc/conn.php';

$errors = [
    'firstnameError' => '',
    'lastnameError' => '',
    'emailError' => '',
];

$Firstname = '';
$Lastname = '';
$email = '';

if (isset($_POST['submit'])) {
    // Sanitize inputs
    $Firstname = mysqli_real_escape_string($conn, $_POST['Firstname']);
    $Lastname = mysqli_real_escape_string($conn, $_POST['Lastname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Validate inputs
    if (empty($Firstname)) {
        $errors['firstnameError'] = 'Please enter your Firstname';
    }

    if (empty($Lastname)) {
        $errors['lastnameError'] = 'Please enter your Lastname';
    }

    if (empty($email)) {
        $errors['emailError'] = 'Please enter your email';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['emailError'] = 'Please enter a correct email';
    }

    // If no errors, insert into database
    if (empty($errors['firstnameError']) && empty($errors['lastnameError']) && empty($errors['emailError'])) {
        $sql = "INSERT INTO users (Firstname, Lastname, email) VALUES ('$Firstname', '$Lastname', '$email')";

        if (mysqli_query($conn, $sql)) {
            echo "<div class='alert alert-success text-center'>Record inserted successfully.</div>";

            // Clear the form values
            $Firstname = '';
            $Lastname = '';
            $email = '';
        } else {
            echo "<div class='alert alert-danger text-center'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>



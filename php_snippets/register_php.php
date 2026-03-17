<?php
$localhost = "localhost";
$root      = "root";
$password  = "";
$database  = "registration";

$conn = mysqli_connect($localhost, $root, $password, $database);
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $firstname = trim($_POST["firstname"] ?? '');
    $lastname  = trim($_POST["lastname"] ?? '');
    $email     = trim($_POST["email"] ?? '');
    $phone     = trim($_POST["phone"] ?? '');

    // Server-side validation (MANDATORY)
    if ($firstname === '' || $lastname === '' || $email === '' || $phone === '') {
        header("Location: register_php.php?error=1");
        exit;
    }

    // Proper SQL sanitization
    $firstname = mysqli_real_escape_string($conn, $firstname);
    $lastname  = mysqli_real_escape_string($conn, $lastname);
    $email     = mysqli_real_escape_string($conn, $email);
    $phone     = mysqli_real_escape_string($conn, $phone);

    $sql = "INSERT INTO users (firstname, lastname, email, phone)
            VALUES ('$firstname', '$lastname', '$email', '$phone')";

    if (mysqli_query($conn, $sql)) {
        header("Location: register.php?success=1");
        exit;
    } else {
    echo "Error: " . mysqli_error($conn);}

}

mysqli_close($conn);
?>



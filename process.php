<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

$fullname = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$qualification = trim($_POST["qualification"] ?? "");
$course = trim($_POST["course"] ?? "");
$address = trim($_POST["address"] ?? "");

$errors = [];

// Validate full name
if (!preg_match("/^[A-Za-z]+(?:[ '-][A-Za-z]+)*$/", $fullname)) {
    $errors[] = "Please enter a valid full name.";
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address.";
}

// Validate phone number
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Phone number must contain exactly 10 digits.";
}

// Validate date of birth
$date = DateTime::createFromFormat("!Y-m-d", $dob);

if (!$date || $date->format("Y-m-d") !== $dob || $date >= new DateTime("today")) {
    $errors[] = "Invalid date of birth.";
}

// Validate gender
if (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors[] = "Invalid gender selection.";
}

// Validate qualification
if (!in_array($qualification, ["High School", "Diploma", "Undergraduate", "Postgraduate"], true)) {
    $errors[] = "Invalid qualification.";
}

// Validate course
if (!in_array($course, [
    "Computer Science",
    "Information Technology",
    "Electronics",
    "Mechanical Engineering",
    "Business Administration"
], true)) {
    $errors[] = "Invalid course selection.";
}

// Validate address
if ($address === "") {
    $errors[] = "Address cannot be empty.";
}

// Securely display submitted information
function clean($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="container">

        <?php if (!empty($errors)): ?>

            <div class="form-header">
                <h1>Submission Failed</h1>
                <p>Please correct the following errors:</p>
            </div>

            <?php foreach ($errors as $error): ?>
                <p class="error-message">
                    <?php echo clean($error); ?>
                </p>
            <?php endforeach; ?>

            <button onclick="window.location.href='index.html'">
                Go Back to Registration
            </button>

        <?php else: ?>

            <div class="success-banner">
                <div class="success-icon">&#10003;</div>
                <h1>Application Submitted!</h1>
                <p>Your registration has been received successfully.</p>
            </div>

            <div class="receipt">

                <h2>Registration Details</h2>

                <div class="detail-card">
                    <span>Full Name</span>
                    <strong><?php echo clean($fullname); ?></strong>
                </div>

                <div class="detail-card">
                    <span>Email Address</span>
                    <strong><?php echo clean($email); ?></strong>
                </div>

                <div class="detail-card">
                    <span>Phone Number</span>
                    <strong><?php echo clean($phone); ?></strong>
                </div>

                <div class="detail-card">
                    <span>Date of Birth</span>
                    <strong><?php echo clean($dob); ?></strong>
                </div>

                <div class="detail-card">
                    <span>Gender</span>
                    <strong><?php echo clean($gender); ?></strong>
                </div>

                <div class="detail-card">
                    <span>Highest Qualification</span>
                    <strong><?php echo clean($qualification); ?></strong>
                </div>

                <div class="detail-card">
                    <span>Course Applying For</span>
                    <strong><?php echo clean($course); ?></strong>
                </div>

                <div class="detail-card">
                    <span>Address</span>
                    <strong><?php echo clean($address); ?></strong>
                </div>

            </div>

            <button onclick="window.location.href='index.html'">
                Back to Registration
            </button>

        <?php endif; ?>

    </div>

</body>

</html>
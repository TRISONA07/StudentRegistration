<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    function clean($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    $name = clean($_POST['name']);
    $dob = clean($_POST['dob']);
    $gender = clean($_POST['gender']);
    $email = clean($_POST['email']);
    $phone = clean($_POST['phone']);
    $address = clean($_POST['address']);
    $college = clean($_POST['college']);
    $course = clean($_POST['course']);
    $year = clean($_POST['year']);

} else {
    header("Location: index.html");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Registration Successful!</h1>

    <p class="subtitle">
        Your details have been submitted successfully.
    </p>

    <h3>Student Information</h3>

    <div class="result">

        <p><b>Full Name:</b> <?php echo $name; ?></p>

        <p><b>Date of Birth:</b> <?php echo $dob; ?></p>

        <p><b>Gender:</b> <?php echo $gender; ?></p>

        <p><b>Email:</b> <?php echo $email; ?></p>

        <p><b>Phone:</b> <?php echo $phone; ?></p>

        <p><b>Address:</b> <?php echo $address; ?></p>

        <p><b>College:</b> <?php echo $college; ?></p>

        <p><b>Course:</b> <?php echo $course; ?></p>

        <p><b>Year:</b> <?php echo $year; ?></p>

    </div>

    <center>
        <a href="index.html" class="back">Back to Registration</a>
    </center>

</div>

</body>
</html>
<?php

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get data from the form
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $course = $_POST['course'];
    $hobbies = $_POST['hobbies'];

    // Check required fields
    if ($fullname == "" || $email == "" || $phone == "" || $course == "") {
        echo "Please fill in all required fields.";
    }

    // Check email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email address.";
    }

    // Display the information
    else {
        echo "<h2>Registration Successful!</h2>";

        echo "Full Name: $fullname <br>";
        echo "Email: $email <br>";
        echo "Phone: $phone <br>";
        echo "Date of Birth: $dob <br>";
        echo "Gender: $gender <br>";
        echo "Address: $address <br>";
        echo "Course: $course <br>";
        echo "Hobbies: $hobbies <br>";
    }

} else {
    echo "No data submitted.";
}

?>
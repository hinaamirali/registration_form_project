<?php

$firstName = isset($_POST['firstname']) ? $_POST['firstname'] : '';
$lastName = isset($_POST['lastname']) ? $_POST['lastname'] : '';
$dateOfBirth = isset($_POST['dateofbirth']) ? $_POST['dateofbirth'] : '';
$emailId = isset($_POST['emailid']) ? $_POST['emailid'] : '';
$mobileNumber = isset($_POST['number']) ? $_POST['number'] : ''; 

$conn = new mysqli('localhost', 'root', '', 'user_database');

if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
} else {
    
    $stmt = $conn->prepare("INSERT INTO registration(first_name, last_name, date_of_birth, email, mobile_number) VALUES (?, ?, ?, ?, ?)");

    if ($stmt === false) {
        die('SQL Prepare failed: ' . $conn->error); 
    }

    $stmt->bind_param("sssss", $firstName, $lastName, $dateOfBirth, $emailId, $mobileNumber);


    if ($stmt->execute()) {
        echo "registration successful!"; 
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>
<?php
$name = $_POST['name'];
$address = $_POST['address'];
$empid = $_POST['empid'];
$email = $_POST['email'];

$conn = mysqli_connect('localhost', 'root', '', 'heraldbd');
$sql = "INSERT INTO employee(empID,name, address, email) VALUES ('$empid','$name', '$address', '$email')";

try {
    mysqli_query($conn, $sql);
    echo "Form submitted successfully!";
} catch (Exception $e) {
    echo "Error: " . mysqli_error($conn);
}
?>
<?php

$conn = new mysqli("localhost", "root", "", "painting_db");

if ($conn->connect_error) {
    die("Connection Failed");
}

$name = $_POST['name'];
$phone = $_POST['phone'];
$service = $_POST['service'];
$address = $_POST['address'];

$sql = "INSERT INTO bookings (name, phone, service, address)
VALUES ('$name', '$phone', '$service', '$address')";

if ($conn->query($sql) === TRUE) {
    echo "Booking Submitted Successfully";
} else {
    echo "Error";
}

$conn->close();

?>
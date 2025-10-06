<?php
// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "contact.tata";  // Ensure this is the correct database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize it
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $service_type = mysqli_real_escape_string($conn, $_POST['service_type']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // SQL query to insert data
    $sql = "INSERT INTO contacts (name, email, phone, service_type, message)
            VALUES ('$name', '$email', '$phone', '$service_type', '$message')";

    // Execute the query
    if ($conn->query($sql) === TRUE) {
        echo "Data inserted successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>

<?php
// Step 1: Connect to the database
$host = "localhost";
$user = "root";
$pass = "";
$db = "student_data";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Step 2: Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Step 3: Get values from the form
$fullname = $_POST['fullname'];
$password = $_POST['password'];
$age = $_POST['age'];

// Step 4: Insert data into the table
$query = "INSERT INTO registration (full_name, user_pass, user_age) VALUES ('$fullname', '$password', '$age')";

if (mysqli_query($conn, $query)) {
    echo "<h3>✅ Registration Successful!</h3>";
    echo "<a href='index.html'>Go Back</a>";
} else {
    echo "❌ Error: " . mysqli_error($conn);
}

// Step 5: Close connection
mysqli_close($conn);
?>

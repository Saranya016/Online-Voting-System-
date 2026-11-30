<?php
$conn = mysqli_connect("localhost", "root", "", "voting_db");
$name = $_POST['name'];
$aadhaar = $_POST['aadhaar'];
$password = $_POST['password'];
$sql = "INSERT INTO voters (name, aadhaar, password) VALUES ('$name', '$aadhaar', '$password')";
if(mysqli_query($conn, $sql)){ echo "Registration Successful! <a href='index.html'>Login</a>"; }
else{ echo "Already Registered or Error"; }
?>

<?php

$conn = mysqli_connect(
    "localhost",
    "root", 
    "password",
    "exam_portal"
);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>
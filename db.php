<?php
$conn = mysqli_connect("localhost", "root", "", "hoteldb");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

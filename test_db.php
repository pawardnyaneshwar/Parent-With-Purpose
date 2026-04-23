<?php
$conn = mysqli_connect("localhost", "parent_purpose_user", "Parents@2025", "parent_purpose");

if (!$conn) {
    die("ERROR: " . mysqli_connect_error());
}

echo "DB CONNECTED SUCCESSFULLY";
<?php
$conn = mysqli_connect(
    "sql101.infinityfree.com",
    "if0_41210035",
    "qPqIIhO39tBYh",
    "if0_41210035_techbyte_database"
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>

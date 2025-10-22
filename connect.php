<?php

$conn = mysqli_connect("localhost", "username", "password", "inventory");

if (!$conn) {
    die("Error " . mysqli_connect_error());
}

?>
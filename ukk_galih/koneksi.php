<?php

$koneksi = mysqli_connect("localhost", "root", "", "db_inventaris");

if (!$koneksi) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
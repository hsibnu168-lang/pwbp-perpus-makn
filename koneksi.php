<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$koneksi = mysqli_connect("localhost", "root", "", "eperpus");

if (mysqli_connect_errno()) {
    echo "Falled to connect to MySQL : " . mysqli_connect_error();
}

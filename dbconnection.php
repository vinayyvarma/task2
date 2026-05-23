<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "task2";

$con = mysqli_connect($host, $user, $pass, $db);

if ($con) {
    echo " database connected successfully";
} else {
    echo "failed connection";
}
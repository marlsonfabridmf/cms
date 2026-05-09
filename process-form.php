<?php

$date = $_POST["date"];
$branch = $_POST["branch"];
$namemaker = $_POST["namemaker"];
$remarks1 = $_POST["remarks1"];
$namecomaker = $_POST["namecomaker"];
$remarks2 = $_POST["remarks2"];





$host = "localhost";
$dbname = "reprice";
$username = "root";
$password = "";
        
$conn = mysqli_connect(hostname: $host,
                       username: $username,
                       password: $password,
                       database: $dbname);
        
if (mysqli_connect_errno()) {
    die("Connection error: " . mysqli_connect_error());
}           
        
$sql = "INSERT INTO verification (date, branch, namemaker, remarks1, namecomaker, remarks2)
        VALUES (?, ?, ?, ?)";

$date = mysqli_stmt_init($conn);


mysqli_stmt_bind_param(
						$date,
                        $branch,
                        $namemaker,
                        $remarks1,
					    $namecomaker,
					    $remarks2);

mysqli_stmt_execute($date);

echo "Record saved.";
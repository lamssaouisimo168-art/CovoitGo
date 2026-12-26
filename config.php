<?php

$host = "127.0.0.1";
$username = "root";
$password = "root";
$database = "users_data";
$port = 3307;

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $connexion = mysqli_connect(
        $host,
        $username,
        $password,
        $database,
        $port
    );

    mysqli_set_charset($connexion, "utf8mb4");

} catch (mysqli_sql_exception $e) {
    die("Erreur de connexion à la base de données.");
}
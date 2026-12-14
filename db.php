<?php

function connectDB(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli('localhost', 'ksu', '1111', 'ksu');
    $conn->set_charset('utf8mb4');

    return $conn;
}

function closeDB(mysqli $conn): void
{
    $conn->close();
}

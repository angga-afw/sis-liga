<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$koneksi = new mysqli('localhost', 'root', '', 'liga');
$koneksi->set_charset('utf8mb4');

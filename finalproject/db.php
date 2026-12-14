<?php
$host = getenv('DB_HOST');
$dbname = getenv('DB_NAME');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$port = getenv('DB_PORT') ? (int)getenv('DB_PORT') : 3306;

if (!$host || !$dbname || !$username || !$password) {
    die("Database configuration missing. Please set DB_HOST, DB_NAME, DB_USER, DB_PASSWORD, and DB_PORT in Vercel Environment Variables.");
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_init();
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);
mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);

if (!mysqli_real_connect($conn, $host, $username, $password, $dbname, $port, NULL, MYSQLI_CLIENT_SSL)) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

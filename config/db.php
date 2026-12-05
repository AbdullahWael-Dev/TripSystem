<?php
$db_server = 'localhost';   
$db_name   = 'Trips';
$db_user   = null;          
$db_pass   = null;          
$dsn = "sqlsrv:Server=$db_server;Database=$db_name;TrustServerCertificate=1";

try {
    $conn = new PDO($dsn, $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    if (defined('DB_TEST')) {
        $db_error = $e->getMessage();
        $conn = null;
    } else {
        http_response_code(500);
        die('Sorry, the database is not available right now.');
    }
}

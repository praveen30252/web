<?php
// MySQL connection settings
define('DB_HOST', 'sql111.infinityfree.com');
define('DB_USER', 'if0_42174773');
define('DB_PASS', 'EqE6M8yO8GO9d');
define('DB_NAME', 'if0_42174773_praveen');

function db_connect(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            http_response_code(500);
            die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

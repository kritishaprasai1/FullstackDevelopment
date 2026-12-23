
<?php

if (PHP_SAPI === 'cli-server') {
    // Local computer using the SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // College server
    $host = 'localhost';
}

$db = 'np03cs4a250136';
$user = 'np03cs4a250136';
$pass = '6yQmXDW2xLUKQi';

$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

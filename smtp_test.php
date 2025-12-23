<?php
$host = 'smtp.gmail.com';
$port = 587;

$connection = @fsockopen($host, $port, $errno, $errstr, 10);

if ($connection) {
    echo "Connected to $host on port $port ✅";
    fclose($connection);
} else {
    echo "Connection failed: $errstr ($errno) ❌";
}

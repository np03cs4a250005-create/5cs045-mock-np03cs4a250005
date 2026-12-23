<?php
if (PHP_SAPI === 'cli-server') {
    
    $host = '127.0.0.1;port=3307';
} else {
    
    $host = 'localhost';
}

$db = 'np03cs4a250005';
$user = 'np03cs4a250005';
$pass = 'xMiMhLx48Ddbvd'; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";


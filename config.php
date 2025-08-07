<?php
// config.php
// This file now loads all secret keys and connects to the database.

// 1. Load the Composer autoloader
require 'vendor/autoload.php';

// 2. Load the .env file variables into the PHP environment
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();


// 3. Assign Razorpay Keys from the environment
$keyId = $_ENV['RAZORPAY_KEY_ID'];
$keySecret = $_ENV['RAZORPAY_KEY_SECRET'];


// 4. Assign Database Credentials from the environment
$db_host = $_ENV['DB_HOST'];
$db_name = $_ENV['DB_DATABASE'];
$db_user = $_ENV['DB_USERNAME'];
$db_pass = $_ENV['DB_PASSWORD'];
$charset = 'utf8mb4';

// 5. Establish the Database Connection using PDO
$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // The $pdo object is now your database connection.
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (\PDOException $e) {
    // If the connection fails, stop the script and show an error.
    // In production, you would log this error instead of showing it to the user.
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
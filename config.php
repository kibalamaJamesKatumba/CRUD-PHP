<?php
    require __DIR__ . "vendor/autoload.php";
    use Dotenv\Dotenv;

    // load .env file
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    $dbHost = $_ENV["DB_HOST"];
    $dbUser = $_ENV["DB_USER"];
    $dbPass = $_ENV["DB_PASS"];
    $dbName = $_ENV["DB_NAME"];
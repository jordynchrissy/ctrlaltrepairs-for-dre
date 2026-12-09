
<?php

// Database connection settings
$dbHost = getenv("DB_HOST") ?: "mysql-193c2dec-jordynchrissy.f.aivencloud.com";
$dbPort = getenv("DB_PORT") ?: "25298";
$dbName = getenv("DB_NAME") ?: "ctrlaltrepairs_db";
$dbUsername = getenv("DB_USER") ?: "avnadmin";
$dbPassword = getenv("DB_PASSWORD") ?: "AVNS_br7NgQfvyh8Wnoqunou";

// PDO configuration
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

// Secure connection to Aiven
if ($dbHost !== "localhost") {
    $options[PDO::MYSQL_ATTR_SSL_CA] = __DIR__ . "/ca.pem";
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
}

// Establish database connection
try {
    $pdo = new PDO(
        "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",
        $dbUsername,
        $dbPassword,
        $options
    );

    // Compatibility with existing website functions
    $db = $pdo;

} catch (PDOException $e) {
    error_log(
        "Ctrl+Alt+Repairs database error: " . $e->getMessage()
    );

    http_response_code(500);

    exit(
        "Sorry, Ctrl+Alt+Repairs couldn't connect to the database."
    );
}


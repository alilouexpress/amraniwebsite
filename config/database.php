<?php
/**
 * Database Configuration & Connection Handler
 * Dr. Amrani Samir - Dental Clinic CMS
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'dental_clinic_cms');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// PDO options for security and performance
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
];

// Create database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        $options
    );
} catch (PDOException $e) {
    // Log error (in production, log to file instead of displaying)
    error_log("Database Connection Error: " . $e->getMessage());
    
    // Display user-friendly error
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed. Please contact support.'
    ]));
}

/**
 * Execute a prepared statement with parameters
 * 
 * @param PDO $pdo Database connection
 * @param string $sql SQL query with placeholders
 * @param array $params Parameters to bind
 * @return PDOStatement
 */
function executeQuery($pdo, $sql, $params = []) {
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("Query Error: " . $e->getMessage());
        throw $e;
    }
}

/**
 * Get single row from database
 * 
 * @param PDO $pdo Database connection
 * @param string $sql SQL query
 * @param array $params Parameters to bind
 * @return array|false
 */
function getRow($pdo, $sql, $params = []) {
    $stmt = executeQuery($pdo, $sql, $params);
    return $stmt->fetch();
}

/**
 * Get all rows from database
 * 
 * @param PDO $pdo Database connection
 * @param string $sql SQL query
 * @param array $params Parameters to bind
 * @return array
 */
function getRows($pdo, $sql, $params = []) {
    $stmt = executeQuery($pdo, $sql, $params);
    return $stmt->fetchAll();
}

/**
 * Insert data and return last insert ID
 * 
 * @param PDO $pdo Database connection
 * @param string $sql SQL query
 * @param array $params Parameters to bind
 * @return string Last insert ID
 */
function insertAndGetId($pdo, $sql, $params = []) {
    executeQuery($pdo, $sql, $params);
    return $pdo->lastInsertId();
}

?>

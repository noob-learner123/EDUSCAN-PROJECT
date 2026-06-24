<?php
/**
 * EduScan — Database Configuration
 * MySQL + XML hybrid storage
 */

define('DB_HOST',     'localhost');
define('DB_NAME',     'eduscan');
define('DB_USER',     'root');       // Change to your MySQL username
define('DB_PASS',     '');           // Change to your MySQL password
define('DB_CHARSET',  'utf8mb4');

define('XML_DIR',     __DIR__ . '/../xml/');
define('UPLOAD_DIR',  __DIR__ . '/../uploads/faces/');

// Create dirs if missing
foreach ([XML_DIR, UPLOAD_DIR] as $d) {
    if (!is_dir($d)) mkdir($d, 0755, true);
}

/**
 * Get PDO database connection
 */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        http_response_code(500);
        die(json_encode(['success' => false, 'message' => 'DB connection failed: ' . $e->getMessage()]));
    }

    return $pdo;
}

/**
 * Run DB setup (creates tables if not exist)
 */
function setupDB(): void {
    $db = getDB();

    $db->exec("
        CREATE TABLE IF NOT EXISTS students (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            sid        VARCHAR(10)  NOT NULL UNIQUE,
            name       VARCHAR(120) NOT NULL,
            age        TINYINT      DEFAULT 0,
            gender     VARCHAR(10)  NOT NULL,
            course     VARCHAR(10)  NOT NULL,
            semester   TINYINT      NOT NULL,
            email      VARCHAR(120) DEFAULT '',
            phone      VARCHAR(20)  DEFAULT '',
            city       VARCHAR(60)  DEFAULT '',
            street     VARCHAR(100) DEFAULT '',
            country    VARCHAR(60)  DEFAULT 'Nepal',
            photo      VARCHAR(120) DEFAULT '',
            created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS days (
            id          INT AUTO_INCREMENT PRIMARY KEY,
            day_number  INT          NOT NULL,
            date        DATE         NOT NULL,
            col_name    VARCHAR(50)  NOT NULL UNIQUE,
            active      TINYINT(1)   DEFAULT 0,
            created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS attendance (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            sid        VARCHAR(10)  NOT NULL,
            day_id     INT          NOT NULL,
            col_name   VARCHAR(50)  NOT NULL,
            scanned_at DATETIME     NOT NULL,
            UNIQUE KEY uq_sid_day (sid, day_id),
            FOREIGN KEY (day_id) REFERENCES days(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
}

// Auto-setup on include
try { setupDB(); } catch (Exception $e) { /* silent */ }

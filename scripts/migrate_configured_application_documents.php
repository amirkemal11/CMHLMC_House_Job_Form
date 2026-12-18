<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASEPATH', __DIR__ . '/../system/');
define('ENVIRONMENT', 'production');
require __DIR__ . '/../application/config/database.php';
$connection = $db[$active_group];
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $mysqli = mysqli_init();
    $mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 8);
    $mysqli->real_connect($connection['hostname'], $connection['username'], $connection['password'], $connection['database']);
    $mysqli->set_charset('utf8mb4');
    $mysqli->query("CREATE TABLE IF NOT EXISTS application_uploaded_documents (id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, application_id INT NOT NULL, program_id INT NOT NULL, document_label VARCHAR(255) NOT NULL, file_name VARCHAR(255) NOT NULL, INDEX application_lookup (application_id, program_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "Configured application document storage is ready.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "Document migration failed: " . $exception->getMessage() . "\n");
    exit(1);
}

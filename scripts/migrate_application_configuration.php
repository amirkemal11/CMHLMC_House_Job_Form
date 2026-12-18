<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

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
    $sql = file_get_contents(__DIR__ . '/../application/migrations/202612180001_application_configuration.sql');
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
        $mysqli->query($statement);
    }
    $legacyPath = __DIR__ . '/../application/config/application_form_settings.json';
    $legacy = is_file($legacyPath) ? json_decode(file_get_contents($legacyPath), true) : null;
    $enabled = is_array($legacy) && array_key_exists('enabled', $legacy) ? (int) (bool) $legacy['enabled'] : 1;
    $deadline = is_array($legacy) && !empty($legacy['deadline']) ? $legacy['deadline'] : null;
    $induction = is_array($legacy) && !empty($legacy['induction_no']) ? (int) $legacy['induction_no'] : 7;
    $stmt = $mysqli->prepare('INSERT IGNORE INTO application_form_settings (id, enabled, deadline, induction_no) VALUES (1, ?, ?, ?)');
    $stmt->bind_param('isi', $enabled, $deadline, $induction);
    $stmt->execute();
    echo "Application configuration tables are ready.\n";
    if (is_array($legacy)) {
        $stored = $mysqli->query('SELECT enabled, deadline, induction_no FROM application_form_settings WHERE id = 1')->fetch_assoc();
        $matches = (int) $stored['enabled'] === $enabled
            && ($stored['deadline'] ?: null) === $deadline
            && (int) $stored['induction_no'] === $induction;
        echo $matches ? "Legacy settings match the database.\n" : "Legacy settings differ; the existing database settings were preserved.\n";
    }
} catch (Throwable $exception) {
    fwrite(STDERR, "Migration failed: " . $exception->getMessage() . "\n");
    exit(1);
}

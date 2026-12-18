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
    $mysqli->begin_transaction();
    $transactionStarted = true;
    $existing = $mysqli->query("SELECT id FROM application_form_configuration WHERE item_type = 'program' AND LOWER(TRIM(label)) = 'bds' LIMIT 1 FOR UPDATE")->fetch_assoc();
    if ($existing) {
        $mysqli->commit();
        echo "BDS already exists; its configuration was preserved.\n";
        exit;
    }
    $mysqli->query("INSERT INTO application_form_configuration (item_type,item_key,label,enabled,number_value,minimum_value) VALUES ('program','seed_bds','BDS',1,4,14)");
    $id = $mysqli->insert_id;
    $stmt = $mysqli->prepare('INSERT INTO application_form_configuration (parent_id,item_type,item_key,label,required,sort_order,minimum_value,maximum_value,number_value,text_value) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $items = array(
        array('specialty','specialty_oral','Oral & Maxillofacial Surgery',0,null,null,null,null),
        array('specialty','specialty_prosthodontics','Prosthodontics',0,null,null,null,null),
        array('band','band_0','Prof percentage',0,0,64.99,0,null),
        array('band','band_1','Prof percentage',0,65,74.99,1,null),
        array('band','band_2','Prof percentage',0,75,79.99,2,null),
        array('band','band_3','Prof percentage',0,80,100,3,null),
        array('document','photo','Photograph',1,null,null,null,'jpg,jpeg,png'),
        array('document','cv','CV',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','cnic','CNIC',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','dmc','BDS marks certificates',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','house_job','House job certificate',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','degree','BDS degree',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','registration','Registration certificate',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','fcps','FCPS Part I result',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','experience','Experience certificate',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','fee','Admission fee proof',1,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','attempt','First-attempt certificates (when applicable)',0,null,null,null,'pdf,doc,docx,jpg,jpeg,png'),
        array('document','publication','Publication certificates (when applicable)',0,null,null,null,'pdf,doc,docx,jpg,jpeg,png')
    );
    foreach ($items as $sort => $item) {
        list($type,$key,$label,$required,$min,$max,$marks,$types) = $item;
        $stmt->bind_param('isssiiddds', $id,$type,$key,$label,$required,$sort,$min,$max,$marks,$types);
        $stmt->execute();
    }
    $mysqli->commit();
    echo "BDS program configuration created and enabled.\n";
} catch (Throwable $exception) {
    if (!empty($transactionStarted)) $mysqli->rollback();
    fwrite(STDERR, "BDS migration failed: " . $exception->getMessage() . "\n");
    exit(1);
}

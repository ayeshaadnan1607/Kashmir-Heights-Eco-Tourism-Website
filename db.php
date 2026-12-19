<?php
$DB_HOST = 'localhost';
$DB_NAME = 'kashmir_heights';
$DB_USER = 'root';
$DB_PASS = '';

$pdo = null;
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    $pdo = null;
}

function format_pkr($amount) {
    return 'PKR ' . number_format((int)$amount);
}

$FALLBACK_PACKAGES = [
    1 => ['id'=>1, 'title'=>'Ratti Gali Glacial Lake Zero-Waste Trek', 'region'=>'Neelum Valley', 'duration_days'=>5, 'difficulty'=>'Moderate', 'price_pkr'=>68000, 'carbon_offset_kg'=>145],
    2 => ['id'=>2, 'title'=>'Leepa Valley Cultural & Terraced Farm Immersion', 'region'=>'Leepa Valley', 'duration_days'=>4, 'difficulty'=>'Easy', 'price_pkr'=>52000, 'carbon_offset_kg'=>110],
    3 => ['id'=>3, 'title'=>'Machiara Wildlife & Toli Pir Ridge Expedition', 'region'=>'Machiara & Poonch', 'duration_days'=>6, 'difficulty'=>'Challenging', 'price_pkr'=>84000, 'carbon_offset_kg'=>180]
];
?>

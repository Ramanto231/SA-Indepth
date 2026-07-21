<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=UTF-8');

$data = get_weather_data();

echo json_encode($data, JSON_PRETTY_PRINT);
exit;
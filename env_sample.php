<?php
if ($_SERVER['HTTP_HOST'] === 'localhost') {
    $db_name = 'land_db';
    $db_id   = 'root';
    $db_pw   = '';
    $db_host = 'localhost';

    // Google Maps APIキー（ローカル開発用）
    $google_map_api_key = 'YOUR_GOOGLE_MAPS_API_KEY_HERE';
} else {
    $db_name = 'YOUR_DB_NAME_HERE';
    $db_id   = 'YOUR_DB_USER_HERE';
    $db_pw   = 'YOUR_DB_PASSWORD_HERE';
    $db_host = 'YOUR_DB_HOST_HERE';

    $google_map_api_key = 'YOUR_GOOGLE_MAPS_API_KEY_HERE';
}

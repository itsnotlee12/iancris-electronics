<?php
/**
 * Database Connection Configuration Template
 *
 * The application uses `config/database.php` which automatically loads
 * local overrides from `config/config.local.php` or `.env`.
 */

$host = getenv('DB_HOST') ?: '127.0.0.1';
$ports_to_try = [3306, 3307, 33060];
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';
$database = getenv('DB_DATABASE') ?: 'iancris_electronics';
?>

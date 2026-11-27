<?php
/**
 * Local Configuration Template
 *
 * Copy this file to `config/config.local.php` and fill in your actual credentials.
 * `config/config.local.php` is ignored by Git to protect sensitive keys.
 */

return [
    'db' => [
        'host' => '127.0.0.1',
        'ports' => [3306, 3307, 33060],
        'username' => 'root',
        'password' => '',
        'database' => 'iancris_electronics',
    ],
    'firebase' => [
        'apiKey' => 'YOUR_FIREBASE_API_KEY',
        'authDomain' => 'your-project-id.firebaseapp.com',
        'projectId' => 'your-project-id',
        'storageBucket' => 'your-project-id.firebasestorage.app',
        'messagingSenderId' => 'YOUR_MESSAGING_SENDER_ID',
        'appId' => 'YOUR_FIREBASE_APP_ID',
        'measurementId' => 'G-XXXXXXXXXX',
    ],
    'google_maps_api_key' => 'YOUR_GOOGLE_MAPS_API_KEY',
    'google_client_id' => 'YOUR_GOOGLE_CLIENT_ID_HERE.apps.googleusercontent.com',
];
?>

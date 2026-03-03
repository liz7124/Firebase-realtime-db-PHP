<?php
require __DIR__ . '/../vendor/autoload.php';

use Kreait\Firebase\Factory;

// Read credentials from JSON file
/*$firebaseCredentials = (__DIR__ . '/../src/firebase_credentials.json');

if (!$firebaseCredentials) {
    die("Could not read Firebase credentials file.");
}

// Decode JSON credentials
$serviceAccount = json_decode($firebaseCredentials, true);

if (!$serviceAccount) {
    die("Invalid Firebase credentials.");
}*/

// Konfigurasi Firebase (Ganti dengan file JSON yang diunduh dari Firebase)
$factory = (new Factory)
    ->withServiceAccount(__DIR__ . '/../src/firebase_credentials.json') // Ganti dengan file JSON Firebase Anda
    ->withDatabaseUri('https://cloud-computing-24dd9-default-rtdb.asia-southeast1.firebasedatabase.app/'); // Ganti dengan URL database Anda

$database = $factory->createDatabase();
?>

<?php

declare(strict_types=1);

// HATALARI EKRANA BASMAYA ZORLA
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);


// 1. En baştaki autoload dosyamızı çağırarak tüm sınıfları projeye tanıtıyoruz
require_once __DIR__ . '/../autoload.php';

use src\Controllers\filmController;

// Gelen HTTP isteğinin URL yolunu (URI) ve metodunu (GET, POST) yakalıyoruz
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

$controller = new filmController();

// --- 🧭 BASİT ROUTER (YÖNLENDİRİCİ) SİSTEMİ ---

// 1. API Ucu: GET /filmleri-listele
if ($requestUri === '/filmleri-listele' && $requestMethod === 'GET') {
    $controller->listele();
}
// 2. API Ucu: POST /film-ekle
elseif ($requestUri === '/film-ekle' && $requestMethod === 'POST') {
    $controller->filmEkle();
}
// 3. API Ucu: POST /yorum-ekle
elseif ($requestUri === '/yorum-ekle' && $requestMethod === 'POST') {
    $controller->yorumEkle();
}
// Geçersiz bir URL girilirse 404 Hatası dönüyoruz
else {
    header('Content-Type: application/json', true, 404);
    echo json_encode([
        'durum' => 'hata',
        'mesaj' => 'Aradığınız API ucu bulunamadı (404 Not Found).'
    ]);
}

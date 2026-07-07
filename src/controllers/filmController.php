<?php

namespace src\controllers;

use src\services\filmServis;
use Exception;

class filmController
{
    private filmServis $filmServis;

    // Controller çalışırken iş mantığını yürütebilmek için FilmServis'i içeri alır
    public function __construct()
    {
        $this->filmServis = new filmServis();
    }

    // 1. API UCU: Filmleri Sıralı ve Sayfalı Şekilde JSON Dönen Metot
    public function listele(): void
    {
        // Tarayıcıdan gelen ?sayfa=1 veya ?limit=5 parametrelerini yakalıyoruz
        $sayfa = isset($_GET['sayfa']) ? (int)$_GET['sayfa'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;

        try {
            $sonuc = $this->filmServis->enYuksekPuanliFilmleriGetir($sayfa, $limit);

            // Dış dünyaya "Bu bir JSON çıktısıdır" mesajı veriyoruz (HTTP Header)
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'durum' => 'başarılı',
                'sayfa' => $sayfa,
                'limit' => $limit,
                'veri'  => $sonuc
            ]);
        } catch (Exception $e) {
            header('Content-Type: application/json', true, 500);
            echo json_encode(['durum' => 'hata', 'mesaj' => $e->getMessage()]);
        }
    }

    // 2. API UCU: Yeni Film Ekleme Ucu
    public function filmEkle(): void
    {
        // Postman veya Frontend'den gelen JSON verisini okuyoruz
        $hamVeri = file_get_contents('php://input');
        $veri = json_decode($hamVeri, true);

        try {
            if (!isset($veri['isim']) || !isset($veri['yonetmen'])) {
                throw new Exception("Eksik veri! 'isim' ve 'yonetmen' alanları zorunludur.");
            }

            $eklendiMi = $this->filmServis->filmEkle($veri['isim'], $veri['yonetmen']);

            header('Content-Type: application/json', true, 201); // 201 Created kodu
            echo json_encode(['durum' => 'başarılı', 'mesaj' => 'Film başarıyla eklendi.']);
        } catch (Exception $e) {
            header('Content-Type: application/json', true, 400); // 400 Bad Request
            echo json_encode(['durum' => 'hata', 'mesaj' => $e->getMessage()]);
        }
    }

    // 3. API UCU: Filme Yorum/Puan Ekleme Ucu
    public function yorumEkle(): void
    {
        $hamVeri = file_get_contents('php://input');
        $veri = json_decode($hamVeri, true);

        try {
            if (!isset($veri['film_id']) || !isset($veri['puan']) || !isset($veri['icerik'])) {
                throw new Exception("Eksik veri! 'film_id', 'puan' ve 'icerik' alanları zorunludur.");
            }

            $eklendiMi = $this->filmServis->yorumEkle(
                (int)$veri['film_id'],
                (int)$veri['puan'],
                $veri['icerik']
            );

            header('Content-Type: application/json', true, 201);
            echo json_encode(['durum' => 'başarılı', 'mesaj' => 'Yorum ve puan başarıyla kaydedildi.']);
        } catch (Exception $e) {
            header('Content-Type: application/json', true, 400);
            echo json_encode(['durum' => 'hata', 'mesaj' => $e->getMessage()]);
        }
    }
}

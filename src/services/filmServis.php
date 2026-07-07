<?php

namespace src\services;

// Kullanacağımız Repository ve Model sınıflarını çağırıyoruz
use src\repositories\filmRepository;
use src\repositories\yorumRepository;
use src\models\film;
use src\models\yorum;

class filmServis
{
    private FilmRepository $filmRepo;
    private YorumRepository $yorumRepo;

    // Sınıf doğarken çalışması için iki veritabanı motorunu da içeri alıyoruz
    public function __construct()
    {
        $this->filmRepo = new FilmRepository();
        $this->yorumRepo = new YorumRepository();
    }

    // YENİ FİLM EKLEME ARACISI
    public function filmEkle(string $isim, string $yonetmen): bool
    {
        $yeniFilm = new Film(null, $isim, $yonetmen);
        return $this->filmRepo->kaydet($yeniFilm);
    }

    // YENİ YORUM EKLEME ARACISI
    public function yorumEkle(int $filmId, int $puan, string $icerik): bool
    {
        $yeniYorum = new Yorum(null, $filmId, $puan, $icerik);
        return $this->yorumRepo->kaydet($yeniYorum);
    }

    // 1. KRİTİK GÖREV: Bir filmin ortalama puanını hesaplayan fonksiyon
    public function ortalamaPuanHesapla(int $filmId): float
    {
        $yorumlar = $this->yorumRepo->filmeGoreYorumlariGetir($filmId);

        if (empty($yorumlar)) {
            return 0.0; // Eğer filme hiç yorum yapılmadıysa varsayılan puan 0.0'dır
        }

        $toplamPuan = 0;
        foreach ($yorumlar as $yorum) {
            $toplamPuan += $yorum->puan;
        }

        // Toplam puanı yorum sayısına bölerek ortalamayı buluyoruz
        return $toplamPuan / count($yorumlar);
    }

    // 2. ve 3. KRİTİK GÖREV: Sıralama ve Sayfalama Yaparak Ana Sayfayı Besleyen Fonksiyon
    public function enYuksekPuanliFilmleriGetir(int $sayfa = 1, int $limit = 5): array
    {
        $tumFilmler = $this->filmRepo->hepsiniGetir();
        $puanliFilmler = [];

        // Her bir filmin yanına dinamik olarak hesapladığımız ortalama puanı ekliyoruz
        foreach ($tumFilmler as $film) {
            $puanliFilmler[] = [
                'film' => $film,
                'ortalama_puan' => $this->ortalamaPuanHesapla($film->id)
            ];
        }

        // PHP'nin usort fonksiyonu ile diziyi ortalama puana göre BÜYÜKTEN KÜÇÜĞE sıralıyoruz
        usort($puanliFilmler, function ($a, $b) {
            return $b['ortalama_puan'] <=> $a['ortalama_puan']; // Uzay gemisi operatörü (<=>) ile sıralama
        });

        // SAYFALAMA (PAGINATION) ALGORİTMASI
        // Verilen sayfa ve limite göre diziden sadece ilgili kısmı kesip alıyoruz
        $offset = ($sayfa - 1) * $limit;

        return array_slice($puanliFilmler, $offset, $limit);
    }
}

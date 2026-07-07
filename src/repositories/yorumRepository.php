<?php

namespace src\repositories;

// Adres gösterme (Import) işlemlerimiz: Kendi sınıflarımızı ve PHP'nin PDO kütüphanesini çağırıyoruz
use config\Database;
use src\models\yorum;
use PDO;

class yorumRepository
{
    private PDO $db;

    // Sınıf çağrıldığı an veritabanı hattını bağlar
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // 1. Veritabanına Yeni Yorum ve Puan Kaydetme
    public function kaydet(Yorum $yorum): bool
    {
        // SQL Injection engellemek için Prepared Statement şablonu
        $sql = "INSERT INTO reviews (movie_id, rating, comment) VALUES (:movie_id, :rating, :comment)";

        $statement = $this->db->prepare($sql);

        // Şablondaki takma adları, Yorum nesnemizdeki Türkçe alanlarla eşleştiriyoruz
        return $statement->execute([
            ':movie_id' => $yorum->filmId,
            ':rating'   => $yorum->puan,
            ':comment'  => $yorum->icerik
        ]);
    }

    // 2. Belirli Bir Filme Ait Tüm Yorumları Veritabanından Çekme
    public function filmeGoreYorumlariGetir(int $filmId): array
    {
        // Sadece istenen filmId değerine sahip yorumları getiren güvenli sorgu
        $sql = "SELECT * FROM reviews WHERE movie_id = :movie_id ORDER BY created_at DESC";

        $statement = $this->db->prepare($sql);
        $statement->execute([':movie_id' => $filmId]);

        $hamYorumlar = $statement->fetchAll();
        $yorumNesneleri = [];

        // Hydration: Veritabanı satırlarını (Array), bizim Yorum nesnemize (Entity) dönüştürüyoruz
        foreach ($hamYorumlar as $satir) {
            $yorumNesneleri[] = new Yorum(
                (int)$satir['id'],
                (int)$satir['movie_id'],
                (int)$satir['rating'],
                $satir['comment'],
                $satir['created_at']
            );
        }

        return $yorumNesneleri;
    }
}

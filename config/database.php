<?php

namespace config;

use PDO;
use PDOException;

class Database
{
    // Proje genelinde tek bir veritabanı bağlantısı (instance) olmasını sağlayan yapı
    private static ?PDO $instance = null;

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $host = '127.0.0.1';
            $db   = 'film_dizi_db';
            $user = 'root';
            $pass = 'secret'; // Docker'da belirlediğimiz şifre
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

            try {
                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Hataları Exception olarak fırlat
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Sonuçları ilişkisel dizi olarak dön
                    PDO::ATTR_EMULATE_PREPARES   => false,                  // Güvenlik için gerçek Prepared Statements kullan
                ]);
            } catch (PDOException $e) {
                // Bağlantı koparsa veya kurulamazsa sistemi durdur ve hatayı fırlat
                throw new PDOException("FilmMetrik Veritabanı Bağlantı Hatası: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}

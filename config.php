<?php
declare(strict_types=1);

 
const DB_HOST = 'localhost';
const DB_NAME = 'smartstop';
const DB_USER = 'root';
const DB_PASS = '';

 
const GMAIL_EMAIL = 'rimdriaa9@gmail.com';
const GMAIL_APP_PASSWORD = 'rejrwiquuowdrzjq';

 
const ADMIN_SIGNUP_KEY = '';

final class Database
{
    private static ?PDO $pdo = null;

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$pdo;
    }
}

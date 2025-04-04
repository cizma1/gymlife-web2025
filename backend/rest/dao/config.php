<?php
class Database {
    private static $host = 'localhost';
    private static $dbName = 'gymsystem';
    private static $username = 'root';
    private static $password = '06062001Adi';
    private static $connection = null;

    public static function connect() {
        if(self::$connection === null){
            try{
                self::$connection = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" .self::$dbName,
                    self::$username,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                    );
            } catch (PDOException $e) {
                die("Connection failde: " . $e->getMessage());
            }
        }
        return self::$connection;
    }
}
?>
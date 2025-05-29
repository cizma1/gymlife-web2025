<?php

class Config {
    public static function DB_NAME() {
        return 'gymsystem';
    }

    public static function DB_PORT() {
        return 3306;
    }

    public static function DB_USER() {
        return 'root';
    }

    public static function DB_PASSWORD() {
        return '06062001Adi';
    }

    public static function DB_HOST() {
        return 'localhost';
    }

    public static function JWT_SECRET(){
        return 'All_Inn_Gym:2025';
    }
}

class Database {
   private static $connection = null;

   public static function connect() {
       if (self::$connection === null) {
           try {
               self::$connection = new PDO(
                   "mysql:host=" . Config::DB_HOST() . 
                   ";dbname=" . Config::DB_NAME() .
                   ";port=" . Config::DB_PORT(),
                   Config::DB_USER(),
                   Config::DB_PASSWORD(),
                   [
                       PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                       PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                   ]
               );
           } catch (PDOException $e) {
               throw new Exceptation("Connection failed: " . $e->getMessage());
           }
       }
       return self::$connection;
   }
}

?>
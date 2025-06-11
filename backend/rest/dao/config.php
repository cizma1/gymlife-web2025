<?php

class Config {
    public static function DB_NAME() {
        return Config::get_env("DB_NAME", "gymsystem");
    }

    public static function DB_PORT() {
        return Config::get_env("DB_PORT", 3306);
    }

    public static function DB_USER() {
        return Config::get_env("DB_USER", 'root');
    }

    public static function DB_PASSWORD() {
        return Config::get_env("DB_PASSWORD", '06062001Adi');
    }

    public static function DB_HOST() {
        return Config::get_env("DB_HOST", '127.0.0.1');
    }

    public static function JWT_SECRET(){
        return Config::get_env("JWT_SECRET", 'All_Inn_Gym:2025');
    }

    public static function get_env($name, $default){
       return isset($_ENV[$name]) && trim($_ENV[$name]) != "" ? $_ENV[$name] : $default;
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
               throw new Exception("Connection failed: " . $e->getMessage());
           }
       }
       return self::$connection;
   }
}

?>
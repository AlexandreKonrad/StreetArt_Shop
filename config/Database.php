<?php

class Database{
    private static ?PDO $instance = null;

    public static function getConnection(){
        if(self::$instance) return self::$instance;

        try{
            self::$instance = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch(PDOException $e){
            die("Erro na conexão com o banco de dados: " . $e->getMessage());
        }

        return self::$instance;
    }
}
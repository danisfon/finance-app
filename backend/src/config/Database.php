<?php

class Database
{
    private string $host = "localhost";
    private string $db_name = "finance_app";
    private string $username = "root";
    private string $password = "";

    public function connect()
    {
        try {
            $conn = new PDO(
                "mysql:host=$this->host;dbname=$this->db_name;charset=utf8",
                $this->username,
                $this->password
            );

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;

        } catch (PDOException $e) {
            die(json_encode([
                "error" => "Erro ao conectar no banco",
                "details" => $e->getMessage()
            ]));
        }
    }
}

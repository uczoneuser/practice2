<?php
class Database
{
    private string $host = 'localhost';
    private string $database = 'bookshelf';
    private string $username = 'root';
    private string $password = '';
    private ?PDO $connection = null;

    public function getConnection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        try {
            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
            return $this->connection;
        } catch (PDOException $exception) {
            http_response_code(500);
            exit('Не удалось подключиться к базе данных. Проверьте импорт bookshelf.sql и настройки php/db.php.');
        }
    }
}

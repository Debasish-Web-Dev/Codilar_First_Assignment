<?php
class Database
{
    private $connection = null;
    public function connect()
    {
        if ($this->connection === null) {
            $this->connection = new mysqli(
                DB_HOST,
                DB_USER,
                DB_PASSWORD,
                DB_NAME,
                DB_PORT
            );
            if ($this->connection->connect_error) {
                die(
                    "Database Connection Failed : "
                    . $this->connection->connect_error
                );
            }
            $this->connection->set_charset("utf8mb4");
        }
        return $this->connection;
    }
    public function disconnect()
    {
        if ($this->connection !== null) {
            $this->connection->close();
            $this->connection = null;
        }
    }
}
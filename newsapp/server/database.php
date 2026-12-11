<?php
// SHARED CONNECTION: PDO talks to MariaDB. Both the API and setup use this function.
// utf8mb4 supports Unicode; native prepared statements separate SQL from user input.
declare(strict_types=1);
function database(array $config): PDO
{
    return new PDO(
        "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset=utf8mb4",
        $config['username'],
        $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]
    );
}
